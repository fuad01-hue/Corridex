<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\ArchitectureController;
use App\Http\Controllers\Web\AuditLogController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LocationController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\ShipmentController;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/architecture', [ArchitectureController::class, 'index'])->name('architecture');

Route::get('/track/lookup', function (Request $request) {
    $ref = strtoupper(trim((string) $request->query('ref', '')));

    if ($ref !== '') {
        $candidateRefCols = ['tracking_number', 'reference_number', 'reference_code', 'shipment_number', 'shipment_code', 'code', 'container_number'];
        $existingRefCols = Schema::hasTable('shipments')
            ? array_values(array_intersect($candidateRefCols, Schema::getColumnListing('shipments')))
            : ['tracking_number'];

        $shipment = null;

        if (!empty($existingRefCols)) {
            $shipment = Shipment::query()
                ->with(['carrier', 'origin', 'destination', 'currentLocation', 'items', 'trackingEvents', 'exceptions'])
                ->where(function ($q) use ($existingRefCols, $ref) {
                    foreach ($existingRefCols as $idx => $col) {
                        if ($idx === 0) {
                            $q->whereRaw("UPPER({$col}) = ?", [$ref]);
                        } else {
                            $q->orWhereRaw("UPPER({$col}) = ?", [$ref]);
                        }
                    }
                })
                ->first();
        }

        if ($shipment) {
            $resolvedNumber = $ref;
            foreach ($existingRefCols as $col) {
                if (!empty($shipment->{$col})) {
                    $resolvedNumber = (string) $shipment->{$col};
                    break;
                }
            }

            $originLoc = $shipment->origin;
            $destLoc = $shipment->destination;
            $currLoc = $shipment->currentLocation;

            $extractCoords = function ($loc, array $fallback): array {
                if (!$loc) {
                    return $fallback;
                }
                $lat = $loc->latitude ?? $loc->lat ?? null;
                $lng = $loc->longitude ?? $loc->lng ?? null;
                if ($lat !== null && $lng !== null && is_numeric($lat) && is_numeric($lng)) {
                    return [(float) $lat, (float) $lng];
                }
                return $fallback;
            };

            $originCoords = $extractCoords($originLoc, [-6.102, 106.882]);
            $destCoords = $extractCoords($destLoc, [51.924, 4.477]);
            $waypointCoords = $extractCoords($currLoc, [
                ($originCoords[0] + $destCoords[0]) / 2,
                ($originCoords[1] + $destCoords[1]) / 2,
            ]);

            $originName = $originLoc->name ?? $originLoc->port_name ?? $originLoc->city ?? $shipment->origin_port ?? 'Origin Port';
            $destName = $destLoc->name ?? $destLoc->port_name ?? $destLoc->city ?? $shipment->destination_port ?? 'Destination Port';
            $currName = $currLoc->name ?? $currLoc->port_name ?? $currLoc->city ?? $shipment->current_location ?? 'In Transit';

            $carrierName = $shipment->carrier->name
                ?? $shipment->carrier->company_name
                ?? $shipment->carrier_name
                ?? 'Corridex Verified Carrier';

            $latestException = $shipment->exceptions->firstWhere('resolved_at', null) ?? $shipment->exceptions->first();
            $exceptionNotice = $shipment->exception_notice
                ?? ($latestException ? ($latestException->title ?? $latestException->type ?? 'Exception') . ': ' . ($latestException->description ?? $latestException->notes ?? 'Active hold on shipment.') : null);

            $cargoSummary = $shipment->cargo
                ?? $shipment->cargo_manifest
                ?? ($shipment->items->isNotEmpty()
                    ? $shipment->items->map(fn ($i) => $i->name ?? $i->description ?? $i->sku ?? 'Item')->take(2)->implode(', ')
                    : 'ISO Containerized Freight');

            $status = strtoupper((string) ($shipment->status ?? 'IN_TRANSIT'));
            $isBreached = (bool) ($shipment->is_sla_breached ?? false);
            $delayHours = (int) ($shipment->delay_hours ?? 0);

            $slaInfo = $shipment->sla_info
                ?? ($isBreached
                    ? 'SLA Breached' . ($delayHours > 0 ? " ({$delayHours}h delay)" : '')
                    : 'Within SLA Target');

            $etaText = $shipment->eta_text
                ?? ($shipment->estimated_arrival
                    ? 'ETA: ' . $shipment->estimated_arrival->format('d M Y H:i')
                    : ($shipment->expected_arrival
                        ? 'ETA: ' . $shipment->expected_arrival->format('d M Y H:i')
                        : ($delayHours > 0 ? "Live ETA: +{$delayHours}h delay" : 'Live ETA Active')));

            return response()->json([
                'data' => [
                    'number'           => $resolvedNumber,
                    'status'           => $status,
                    'carrier'          => $carrierName,
                    'is_sla_breached'  => $isBreached,
                    'sla_info'         => $slaInfo,
                    'last_sync'        => optional($shipment->updated_at)->diffForHumans() ?? 'Just now',
                    'origin'           => $originName,
                    'origin_terminal'  => $originLoc->terminal ?? $originLoc->code ?? $shipment->origin_terminal ?? 'Origin Terminal',
                    'transit_mode'     => strtoupper((string) ($shipment->transit_mode ?? $shipment->corridor ?? $shipment->transport_mode ?? 'MULTI-CORRIDOR FREIGHT')),
                    'current_location' => $currName,
                    'destination'      => $destName,
                    'dest_terminal'    => $destLoc->terminal ?? $destLoc->code ?? $shipment->dest_terminal ?? 'Destination Terminal',
                    'eta_text'         => $etaText,
                    'cargo'            => $cargoSummary,
                    'weather'          => $currLoc->weather ?? $destLoc->weather ?? $shipment->weather ?? 'Live hub telemetry active',
                    'exception_notice' => $exceptionNotice,
                    'coords'           => [
                        'origin'      => $originCoords,
                        'waypoint'    => $waypointCoords,
                        'destination' => $destCoords,
                    ],
                ],
            ]);
        }
    }

    $samples = [
        'TRC-2026-SEA-EU-001' => [
            'number'           => 'TRC-2026-SEA-EU-001',
            'status'           => 'IN_TRANSIT',
            'carrier'          => 'MSC Mediterranean Shipping Co',
            'is_sla_breached'  => true,
            'sla_info'         => '12h SLA Limit (Breached: 48h delay)',
            'last_sync'        => '2 mins ago (AIS / Port Net)',
            'origin'           => 'Jakarta (IDJKT)',
            'origin_terminal'  => 'Tanjung Priok Container Terminal',
            'transit_mode'     => 'DEEP-SEA MARITIME • SUEZ TRANSIT',
            'current_location' => 'Waypoint: Suez Canal Transit Hub',
            'destination'      => 'Rotterdam (NLRTM)',
            'dest_terminal'    => 'Maasvlakte Deepwater Hub',
            'eta_text'         => 'Live ETA: +48h beyond contract baseline',
            'cargo'            => 'Industrial Electronics & Power Inverters',
            'weather'          => 'Rotterdam: 14°C, Wind 18 km/h NW',
            'exception_notice' => 'Customs Hold: Supplementary manifest audit underway at Suez Canal Transit Hub.',
            'coords'           => [
                'origin'      => [-6.102, 106.882],
                'waypoint'    => [30.044, 32.550],
                'destination' => [51.924, 4.477],
            ],
        ],
        'TRC-2026-ASIA-NA-002' => [
            'number'           => 'TRC-2026-ASIA-NA-002',
            'status'           => 'IN_TRANSIT',
            'carrier'          => 'Maersk Trans-Pacific Line',
            'is_sla_breached'  => false,
            'sla_info'         => '18h SLA Limit (Within Target)',
            'last_sync'        => 'Just now (AIS / Port Net)',
            'origin'           => 'Singapore (SGSIN)',
            'origin_terminal'  => 'Tuas Mega Port Terminal',
            'transit_mode'     => 'TRANS-PACIFIC CONTAINER • NORTH PACIFIC',
            'current_location' => 'Waypoint: Busan Transshipment Hub',
            'destination'      => 'Los Angeles (USLAX)',
            'dest_terminal'    => 'Pier 400 Container Terminal',
            'eta_text'         => 'On Schedule • Expected Arrival 11 Dec 2026',
            'cargo'            => 'Semiconductor Control Assemblies',
            'weather'          => 'Los Angeles: 17°C, Wind 14 km/h W',
            'exception_notice' => null,
            'coords'           => [
                'origin'      => [1.264, 103.822],
                'waypoint'    => [35.102, 129.040],
                'destination' => [33.740, -118.260],
            ],
        ],
        'TRC-2026-SEA-AU-003' => [
            'number'           => 'TRC-2026-SEA-AU-003',
            'status'           => 'DELIVERED',
            'carrier'          => 'ANL / CMA CGM Oceania',
            'is_sla_breached'  => false,
            'sla_info'         => '24h SLA Limit (Completed On Time)',
            'last_sync'        => 'Verified POD (Port Net)',
            'origin'           => 'Singapore (SGSIN)',
            'origin_terminal'  => 'Pasir Panjang Terminal',
            'transit_mode'     => 'SOUTH-BOUND MARITIME • DIRECT LANE',
            'current_location' => 'Cleared & Delivered at Melbourne Terminal',
            'destination'      => 'Melbourne (AUMEL)',
            'dest_terminal'    => 'Webb Dock International Terminal',
            'eta_text'         => 'Delivered On Time • 28 Nov 2026',
            'cargo'            => 'Precision Cold-Chain & Industrial Sensors',
            'weather'          => 'Melbourne: 19°C, Wind 16 km/h S',
            'exception_notice' => null,
            'coords'           => [
                'origin'      => [1.264, 103.822],
                'waypoint'    => [-7.200, 112.730],
                'destination' => [-37.828, 144.906],
            ],
        ],
    ];

    if (isset($samples[$ref])) {
        return response()->json(['data' => $samples[$ref]]);
    }

    return response()->json(['message' => 'Shipment not found'], 404);
})->name('public.track.lookup');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Port & Hub Autocomplete Search + On-the-Fly Geoapify Resolution
    Route::get('/locations/search', [LocationController::class, 'search'])->name('locations.search');
    Route::post('/locations/resolve', [LocationController::class, 'resolve'])
        ->middleware('role:admin,operator')
        ->name('locations.resolve');

    // Shipment Directory & Management
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::post('/shipments', [ShipmentController::class, 'store'])
        ->middleware('role:admin,operator')
        ->name('shipments.store');
    Route::get('/shipments/{id}', [ShipmentController::class, 'show'])->name('shipments.show');

    // Operator Control Panel Actions
    Route::post('/shipments/{id}/tracking', [ShipmentController::class, 'appendTracking'])
        ->middleware('role:admin,operator')
        ->name('shipments.tracking.store');
    Route::post('/shipments/{id}/exceptions', [ShipmentController::class, 'storeException'])
        ->middleware('role:admin,operator')
        ->name('shipments.exceptions.store');
    Route::patch('/exceptions/{id}', [ShipmentController::class, 'resolveException'])
        ->middleware('role:admin,operator')
        ->name('exceptions.resolve');

    // In-App Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Enterprise Audit Logs (Admin Only)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('role:admin')
        ->name('audit-logs.index');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}