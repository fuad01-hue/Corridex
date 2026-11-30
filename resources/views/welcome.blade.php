<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Corridex — Modern Multi-Corridor Maritime & Air Freight Visibility Portal.">
    <title>CORRIDEX — Global Container &amp; Freight Visibility Portal</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-icon.png') }}">

    <!-- Pre-load blocking script to prevent Flash of Unstyled Content (FOUC) -->
    <script>
        (function () {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();

        window.toggleTheme = function () {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark } }));
        };
    </script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        slate: {
                            850: '#151d2a',
                            950: '#0b0f17',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Leaflet & Esri World Street Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-[#070B12] dark:text-slate-100 antialiased min-h-screen flex flex-col transition-colors duration-200 selection:bg-sky-500 selection:text-white" x-data="corridexLanding()" x-init="init()">

    <!-- Floating Bubble Navigation Header (Menyatu seperti kapsul saat di-scroll) -->
    <header class="fixed top-3 sm:top-4 inset-x-0 z-50 px-3 sm:px-6 lg:px-8 pointer-events-none transition-all duration-300">
        <div
            :class="isScrolled
                ? 'max-w-5xl rounded-full px-4 sm:px-6 h-16 bg-white/95 dark:bg-[#0B111A]/90 backdrop-blur-xl shadow-xl shadow-slate-900/10 dark:shadow-black/50 border-slate-200/90 dark:border-slate-700/80'
                : 'max-w-7xl rounded-2xl px-4 sm:px-6 h-16 bg-white/95 dark:bg-[#0B111A]/95 backdrop-blur-md shadow-sm shadow-slate-900/5 dark:shadow-black/30 border-slate-200 dark:border-slate-800/80'"
            class="mx-auto pointer-events-auto border flex items-center justify-between transition-all duration-300 ease-out"
        >
            <a href="{{ url('/') }}" class="flex items-center gap-3 group shrink-0">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-br from-sky-500 to-blue-600 text-white shadow-md shadow-sky-500/25 ring-1 ring-white/15 group-hover:scale-105 transition p-1.5">
                    <img src="{{ asset('images/logo-white.png') }}" alt="CX Logo" class="w-full h-auto object-contain">
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-1.5">
                        <span class="font-extrabold text-base tracking-tight text-slate-900 dark:text-white leading-none">CORRIDEX</span>
                        <span class="text-[9px] font-mono font-bold uppercase tracking-widest px-1.5 py-0.5 rounded bg-sky-50 dark:bg-sky-950/80 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800">PORTAL</span>
                    </div>
                    <span class="text-[9px] font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Maritime &amp; Air Freight Visibility</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center space-x-1 text-xs font-semibold">
                <a href="#public-tracking" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 transition">
                    Track Container
                </a>
                <a href="#services-section" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 transition">
                    Platform Services
                </a>
                <a href="#corridors-section" class="px-3 py-2 rounded-lg text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 transition">
                    Trade Corridors
                </a>
            </nav>

            <div class="flex items-center space-x-3 shrink-0">
                <button type="button" onclick="toggleTheme()" aria-label="Toggle theme" class="p-2 text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-800/80 transition focus:outline-none" title="Toggle Light / Dark theme">
                    <svg class="w-4 h-4 text-amber-400 hidden dark:block" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                    </svg>
                    <svg class="w-4 h-4 text-slate-600 block dark:hidden" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl shadow-sm shadow-sky-600/20 transition">
                        <span>Control Center</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl shadow-sm shadow-sky-600/20 transition">
                        <span>Sign In</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        <!-- Ocean Hero & Centered Tracking Search -->
        <section id="public-tracking" class="relative overflow-hidden bg-gradient-to-b from-sky-50 via-white to-slate-50 dark:from-[#0A1628] dark:via-[#08101E] dark:to-[#070B12] border-b border-slate-200/80 dark:border-slate-800/80 pt-24 pb-16">
            <!-- Subtle Background Illustrations (Port Crane & Container Stack SVGs) -->
            <div class="pointer-events-none absolute inset-0 overflow-hidden opacity-25 dark:opacity-15">
                <!-- Left Port Gantry Crane SVG -->
                <svg class="hidden lg:block absolute -left-8 bottom-0 w-72 h-72 text-sky-600 dark:text-sky-400" viewBox="0 0 240 240" fill="none">
                    <path d="M35 220V52H175L205 68H35" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M55 220V52M35 90L55 52M55 90L35 52M35 140H55M35 180H55" stroke="currentColor" stroke-width="3"/>
                    <path d="M135 68V125" stroke="currentColor" stroke-width="2.5" stroke-dasharray="4 4"/>
                    <rect x="112" y="125" width="46" height="24" rx="2" fill="currentColor" fill-opacity="0.25" stroke="currentColor" stroke-width="2.5"/>
                    <rect x="75" y="192" width="54" height="28" rx="2" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="2.5"/>
                    <rect x="133" y="192" width="54" height="28" rx="2" fill="currentColor" fill-opacity="0.35" stroke="currentColor" stroke-width="2.5"/>
                    <rect x="104" y="164" width="54" height="28" rx="2" fill="currentColor" fill-opacity="0.25" stroke="currentColor" stroke-width="2.5"/>
                </svg>

                <!-- Right Container Vessel Silhouette SVG -->
                <svg class="hidden lg:block absolute -right-10 bottom-4 w-80 h-64 text-blue-600 dark:text-cyan-400" viewBox="0 0 320 200" fill="none">
                    <path d="M25 145H270L298 112H45L25 145Z" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/>
                    <rect x="215" y="72" width="38" height="40" rx="2" fill="currentColor" fill-opacity="0.25" stroke="currentColor" stroke-width="2.5"/>
                    <rect x="223" y="54" width="18" height="18" rx="2" fill="currentColor" fill-opacity="0.35" stroke="currentColor" stroke-width="2"/>
                    <rect x="65" y="88" width="42" height="24" rx="2" fill="currentColor" fill-opacity="0.25" stroke="currentColor" stroke-width="2"/>
                    <rect x="111" y="88" width="42" height="24" rx="2" fill="currentColor" fill-opacity="0.15" stroke="currentColor" stroke-width="2"/>
                    <rect x="157" y="88" width="42" height="24" rx="2" fill="currentColor" fill-opacity="0.3" stroke="currentColor" stroke-width="2"/>
                    <rect x="88" y="64" width="42" height="24" rx="2" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="2"/>
                    <rect x="134" y="64" width="42" height="24" rx="2" fill="currentColor" fill-opacity="0.35" stroke="currentColor" stroke-width="2"/>
                    <path d="M10 162C35 154 60 170 85 162C110 154 135 170 160 162C185 154 210 170 235 162C260 154 285 170 310 162" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                </svg>
            </div>

            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto space-y-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-sky-100/90 dark:bg-sky-950/80 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Real-Time Container &amp; Air Cargo Visibility</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                        Track Your Containers &amp; Shipments Worldwide
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl mx-auto">
                        Enter a shipment or container reference to inspect live corridor progress, deterministic SLA status, hub weather, and active exceptions.
                    </p>
                </div>

                <!-- Centered Hero Tracking Search Box -->
                <div class="mt-8 max-w-3xl mx-auto bg-white dark:bg-[#0F172A] rounded-2xl shadow-xl shadow-sky-900/5 dark:shadow-black/40 border border-slate-200 dark:border-slate-800 p-4 sm:p-6">
                    <form @submit.prevent="searchShipment()" class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-sky-600 dark:text-sky-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input
                                type="text"
                                x-model="searchQuery"
                                placeholder="Enter tracking number (e.g. TRC-2026-SEA-EU-001)"
                                class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 text-sm font-medium focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:outline-none transition"
                            >
                        </div>
                        <button type="submit" :disabled="isLoading" class="px-6 py-3.5 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 disabled:opacity-60 text-white font-bold rounded-xl shadow-md shadow-sky-600/20 text-sm transition flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                            <span x-text="isLoading ? 'Tracking...' : 'Track Shipment'"></span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>

                    <!-- Not Found Alert -->
                    <template x-if="errorMessage">
                        <div class="mt-4 p-3 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-xs font-semibold text-rose-700 dark:text-rose-300" x-text="errorMessage"></div>
                    </template>

                    <!-- Muncul hanya setelah Track Shipment ditekan -->
                    <div x-show="hasSearched && activeResult" x-transition>
                        <div class="mt-5 border border-slate-200/90 dark:border-slate-800 rounded-xl bg-slate-50/70 dark:bg-[#0B1120] overflow-hidden shadow-xs divide-y divide-slate-200 dark:divide-slate-800/80">
                            <!-- Top Metadata Bar -->
                            <div class="p-3.5 sm:p-4 bg-white dark:bg-slate-900/90 flex flex-wrap items-center justify-between gap-3 text-xs">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-mono font-bold text-sm tracking-tight text-slate-900 dark:text-white" x-text="activeResult.number"></span>
                                    <span class="text-[10px] px-2 py-0.5 rounded font-mono font-bold uppercase tracking-wider" :class="activeResult.statusBadgeClass" x-text="activeResult.status"></span>
                                    <div class="hidden sm:flex items-center gap-1.5 text-slate-400 dark:text-slate-500 text-[11px]">
                                        <span>&bull;</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <span class="font-medium text-slate-700 dark:text-slate-300" x-text="activeResult.carrier"></span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2.5 shrink-0">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-mono font-bold border" :class="activeResult.isSlaBreached ? 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-900/60' : 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-900/60'">
                                        <span class="w-1.5 h-1.5 rounded-full" :class="activeResult.isSlaBreached ? 'bg-rose-500' : 'bg-emerald-500'"></span>
                                        <span x-text="activeResult.slaInfo"></span>
                                    </span>
                                    <div class="flex items-center gap-1 text-[10px] text-slate-400 dark:text-slate-500 font-mono pl-1 border-l border-slate-200 dark:border-slate-800">
                                        <svg class="w-3 h-3 text-emerald-500 animate-pulse shrink-0" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3"/></svg>
                                        <span class="hidden md:inline text-slate-400">Sync:</span>
                                        <span class="text-slate-600 dark:text-slate-400" x-text="activeResult.lastSync || 'Just now (UTC)'"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Corridor Progress & Waypoints -->
                            <div class="p-4 sm:p-5">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                                    <div class="sm:col-span-4">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[9px] font-mono font-bold uppercase tracking-wider px-1.5 py-0.5 rounded bg-slate-200/70 dark:bg-slate-800 text-slate-700 dark:text-slate-300">POL</span>
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Origin Port</span>
                                        </div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white mt-1" x-text="activeResult.origin"></div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 truncate" x-text="activeResult.originTerminal"></div>
                                    </div>

                                    <div class="sm:col-span-4 flex flex-col items-center justify-center text-center px-1">
                                        <div class="text-[10px] font-mono uppercase tracking-wider font-semibold text-sky-700 dark:text-sky-300" x-text="activeResult.transitMode"></div>
                                        <div class="w-full flex items-center gap-1.5 my-2">
                                            <div class="w-2.5 h-2.5 rounded-full ring-2 ring-sky-500/30 bg-sky-600 shrink-0"></div>
                                            <div class="h-0.5 flex-1 bg-slate-200 dark:bg-slate-800 relative">
                                                <div class="absolute inset-y-0 left-0 bg-sky-500 rounded-full" :style="'width: ' + (activeResult.status === 'DELIVERED' ? '100%' : '55%')"></div>
                                            </div>
                                            <div class="w-2 h-2 rounded-full border border-sky-400 dark:border-sky-500 bg-white dark:bg-slate-900 shrink-0"></div>
                                            <div class="h-0.5 flex-1 bg-slate-200 dark:bg-slate-800 relative">
                                                <div class="absolute inset-y-0 left-0 bg-sky-500 rounded-full" :style="'width: ' + (activeResult.status === 'DELIVERED' ? '100%' : '0%')"></div>
                                            </div>
                                            <div class="w-2.5 h-2.5 rounded-full shrink-0" :class="activeResult.status === 'DELIVERED' ? 'ring-2 ring-emerald-500/30 bg-emerald-600' : 'bg-slate-300 dark:bg-slate-700'"></div>
                                        </div>
                                        <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800/80 text-[10px] font-medium text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700/60 max-w-full">
                                            <svg class="w-3 h-3 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="truncate" x-text="activeResult.currentLocation"></span>
                                        </div>
                                    </div>

                                    <div class="sm:col-span-4 sm:text-right">
                                        <div class="flex items-center sm:justify-end gap-1.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Destination Port</span>
                                            <span class="text-[9px] font-mono font-bold uppercase tracking-wider px-1.5 py-0.5 rounded bg-slate-200/70 dark:bg-slate-800 text-slate-700 dark:text-slate-300">POD</span>
                                        </div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white mt-1" x-text="activeResult.destination"></div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 truncate" x-text="activeResult.destTerminal"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3 Telemetry Cards -->
                            <div class="p-3.5 sm:p-4 bg-white/70 dark:bg-slate-900/50">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                    <div class="bg-white dark:bg-slate-900 rounded-lg p-3 border border-slate-200/90 dark:border-slate-800 shadow-2xs flex flex-col justify-between">
                                        <div class="flex items-center justify-between text-slate-400 mb-1.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider">ETA &amp; Delay Status</span>
                                            <svg class="w-3.5 h-3.5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200 text-xs" x-html="activeResult.etaText"></div>
                                        <div class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">Deterministic SLA evaluation</div>
                                    </div>

                                    <div class="bg-white dark:bg-slate-900 rounded-lg p-3 border border-slate-200/90 dark:border-slate-800 shadow-2xs flex flex-col justify-between">
                                        <div class="flex items-center justify-between text-slate-400 mb-1.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider">Cargo Manifest</span>
                                            <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200 text-xs truncate" x-text="activeResult.cargo"></div>
                                        <div class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">Standard ISO containerized unit</div>
                                    </div>

                                    <div class="bg-white dark:bg-slate-900 rounded-lg p-3 border border-slate-200/90 dark:border-slate-800 shadow-2xs flex flex-col justify-between">
                                        <div class="flex items-center justify-between text-slate-400 mb-1.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider">Hub Telemetry</span>
                                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                                        </div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200 text-xs truncate" x-text="activeResult.weather"></div>
                                        <div class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">Live maritime station report</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Exception Notice Banner -->
                            <template x-if="activeResult.exceptionNotice">
                                <div class="p-3.5 bg-amber-50/90 dark:bg-amber-950/30 border-t border-amber-200/80 dark:border-amber-900/50">
                                    <div class="flex items-start gap-2 text-xs text-amber-900 dark:text-amber-200">
                                        <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        <div class="flex-1">
                                            <span class="font-bold">Active Hold / Exception:</span>
                                            <span class="ml-1" x-text="activeResult.exceptionNotice"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Result Card Footer Link -->
                            <div class="px-4 py-2.5 bg-slate-100/70 dark:bg-slate-900/80 flex items-center justify-between text-xs">
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Telemetry stream verified via Corridex API &bull; Public access
                                </span>
                                <button
                                    type="button"
                                    @click="showTelemetry = !showTelemetry"
                                    class="inline-flex items-center gap-1 font-semibold text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 transition text-[11px] group cursor-pointer"
                                >
                                    <span x-text="showTelemetry ? 'Hide Corridor Telemetry' : 'Inspect Full Corridor Telemetry'"></span>
                                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Public Corridor Telemetry Drawer / Panel -->
                            <div x-show="showTelemetry" x-transition class="p-4 bg-white dark:bg-slate-900/90 border-t border-slate-200 dark:border-slate-800 space-y-2.5 text-xs">
                                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    <span>Corridor Telemetry &amp; Checkpoint Log</span>
                                    <span class="font-mono text-sky-600 dark:text-sky-400" x-text="activeResult.number"></span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800">
                                        <div class="text-[10px] font-semibold text-slate-400 uppercase">Current Corridor Position</div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5" x-text="activeResult.currentLocation"></div>
                                    </div>
                                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800">
                                        <div class="text-[10px] font-semibold text-slate-400 uppercase">SLA &amp; Schedule Evaluation</div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5" x-text="activeResult.slaInfo"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Esri World Street Map Corridor Panel -->
                            <div x-show="showMap" x-transition class="bg-white dark:bg-slate-900/90 border-t border-slate-200 dark:border-slate-800">
                                <div class="px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs border-b border-slate-200/70 dark:border-slate-800/80">
                                    <div class="flex items-center gap-2 font-bold text-slate-800 dark:text-slate-100">
                                        <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                                        <span>Esri World Street Corridor Map</span>
                                    </div>
                                    <div class="font-mono text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                        <span x-text="activeResult.origin"></span>
                                        <span>&rarr;</span>
                                        <span x-text="activeResult.currentLocation"></span>
                                        <span>&rarr;</span>
                                        <span x-text="activeResult.destination"></span>
                                    </div>
                                </div>
                                <div id="corridor-map" class="w-full h-72 sm:h-80 z-10"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Platform Services Section -->
        <section id="services-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-mono font-bold uppercase tracking-widest text-sky-600 dark:text-sky-400">Unified Freight Intelligence</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">Everything Needed for Global Cargo Control</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                <div class="p-6 rounded-2xl bg-white dark:bg-[#0F172A] border border-slate-200 dark:border-slate-800 shadow-xs space-y-2">
                    <div class="text-sm font-extrabold text-slate-900 dark:text-white">Live Corridor Waypoints</div>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Track vessel milestones, canal transits, and port terminal arrivals with real-time status badges.
                    </p>
                </div>
                <div class="p-6 rounded-2xl bg-white dark:bg-[#0F172A] border border-slate-200 dark:border-slate-800 shadow-xs space-y-2">
                    <div class="text-sm font-extrabold text-slate-900 dark:text-white">Deterministic SLA Engine</div>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Evaluate transit windows automatically to highlight SLA breaches and schedule deviations early.
                    </p>
                </div>
                <div class="p-6 rounded-2xl bg-white dark:bg-[#0F172A] border border-slate-200 dark:border-slate-800 shadow-xs space-y-2">
                    <div class="text-sm font-extrabold text-slate-900 dark:text-white">Exception &amp; Hub Weather</div>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Monitor customs holds, weather swells, and port station conditions along active trade lanes.
                    </p>
                </div>
            </div>
        </section>

        <!-- Trade Corridors Section -->
        <section id="corridors-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="rounded-2xl bg-white dark:bg-[#0F172A] border border-slate-200 dark:border-slate-800 p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-1.5">
                    <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-sky-600 dark:text-sky-400">Active Trade Corridors</span>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white">SEA–EU &bull; ASIA–NA &bull; SEA–AU</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 max-w-xl">
                        Connecting major maritime hubs in Indonesia, Singapore, Europe, North America, and Oceania.
                    </p>
                </div>
                <a href="#public-tracking" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition shrink-0">
                    Inspect Live Corridor
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-[#0B111A] border-t border-slate-200 dark:border-slate-800 py-6 text-xs text-slate-500 dark:text-slate-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Corridex" class="w-5 h-5 rounded">
                <span><strong class="text-slate-800 dark:text-slate-200">CORRIDEX</strong> &bull; Multi-Corridor Freight Visibility Engine</span>
            </div>
            <div class="font-mono text-[11px]">&copy; {{ date('Y') }} Corridex Maritime Telemetry</div>
        </div>
    </footer>

    <script>
        function corridexLanding() {
            function formatShipment(d) {
                const status = d.status || 'IN_TRANSIT';
                const statusBadgeClass = status === 'DELIVERED'
                    ? 'bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800'
                    : status === 'IN_TRANSIT'
                        ? 'bg-amber-100 dark:bg-amber-950 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800'
                        : 'bg-sky-100 dark:bg-sky-950 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800';

                return {
                    number: d.number,
                    status: status,
                    statusBadgeClass: statusBadgeClass,
                    carrier: d.carrier || 'Corridex Verified Carrier',
                    origin: d.origin || 'Origin Port',
                    originTerminal: d.origin_terminal || 'Origin Terminal',
                    transitMode: d.transit_mode || 'MARITIME CORRIDOR',
                    currentLocation: d.current_location || 'In Transit',
                    destination: d.destination || 'Destination Port',
                    destTerminal: d.dest_terminal || 'Destination Terminal',
                    slaInfo: d.sla_info || 'SLA Active',
                    isSlaBreached: Boolean(d.is_sla_breached),
                    lastSync: d.last_sync || 'Just now (UTC)',
                    etaText: d.eta_text || 'Live ETA Active',
                    cargo: d.cargo || 'ISO Containerized Freight',
                    weather: d.weather || 'Live hub telemetry active',
                    exceptionNotice: d.exception_notice || null,
                    coords: d.coords || {
                        origin: [-6.102, 106.882],
                        waypoint: [1.264, 103.822],
                        destination: [51.924, 4.477],
                    },
                };
            }

            return {
                isScrolled: false,
                searchQuery: '',
                activeResult: null,
                hasSearched: false,
                isLoading: false,
                errorMessage: '',
                showTelemetry: false,
                showMap: false,
                mapInstance: null,
                mapLayerGroup: null,

                init() {
                    const handleScroll = () => {
                        this.isScrolled = window.scrollY > 24;
                    };
                    handleScroll();
                    window.addEventListener('scroll', handleScroll, { passive: true });
                },

                async searchShipment() {
                    const rawQuery = (this.searchQuery || '').trim();
                    if (!rawQuery) return;

                    const normalized = rawQuery.toUpperCase();
                    this.isLoading = true;
                    this.errorMessage = '';

                    try {
                        const url = `{{ route('public.track.lookup') }}?ref=${encodeURIComponent(normalized)}`;
                        const response = await fetch(url, {
                            headers: { 'Accept': 'application/json' },
                        });

                        if (!response.ok) {
                            this.hasSearched = false;
                            this.showMap = false;
                            this.errorMessage = `Tracking number "${normalized}" was not found.`;
                            return;
                        }

                        const payload = await response.json();
                        const d = payload.data || payload;

                        if (!d || !d.number) {
                            this.hasSearched = false;
                            this.showMap = false;
                            this.errorMessage = `Tracking number "${normalized}" was not found.`;
                            return;
                        }

                        this.searchQuery = d.number;
                        this.activeResult = formatShipment(d);
                        this.hasSearched = true;
                        this.showMap = true;
                        this.$nextTick(() => this.renderCorridorMap());
                    } catch (e) {
                        console.error('Lookup error:', e);
                        this.errorMessage = 'Unable to reach tracking service.';
                    } finally {
                        this.isLoading = false;
                    }
                },

                renderCorridorMap() {
                    const mapEl = document.getElementById('corridor-map');
                    if (!mapEl || typeof L === 'undefined' || !this.activeResult) return;

                    const c = this.activeResult.coords || {
                        origin: [-6.102, 106.882],
                        waypoint: [30.044, 32.550],
                        destination: [51.924, 4.477],
                    };

                    if (!this.mapInstance) {
                        this.mapInstance = L.map('corridor-map', {
                            zoomControl: true,
                            scrollWheelZoom: false,
                        }).setView(c.waypoint, 3);

                        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                            attribution: 'Tiles &copy; Esri',
                            maxZoom: 18,
                        }).addTo(this.mapInstance);

                        this.mapLayerGroup = L.layerGroup().addTo(this.mapInstance);
                    }

                    this.mapLayerGroup.clearLayers();

                    const routePoints = [c.origin, c.waypoint, c.destination];

                    L.polyline(routePoints, {
                        color: '#0284c7',
                        weight: 3.5,
                        opacity: 0.85,
                        dashArray: '8, 8',
                    }).addTo(this.mapLayerGroup);

                    L.circleMarker(c.origin, { radius: 7, color: '#0284c7', fillColor: '#38bdf8', fillOpacity: 0.9 })
                        .bindPopup(`<strong>POL:</strong> ${this.activeResult.origin}`)
                        .addTo(this.mapLayerGroup);

                    L.circleMarker(c.waypoint, { radius: 8, color: '#059669', fillColor: '#34d399', fillOpacity: 0.95 })
                        .bindPopup(`<strong>Active Waypoint:</strong> ${this.activeResult.currentLocation}`)
                        .addTo(this.mapLayerGroup);

                    L.circleMarker(c.destination, { radius: 7, color: '#4f46e5', fillColor: '#818cf8', fillOpacity: 0.9 })
                        .bindPopup(`<strong>POD:</strong> ${this.activeResult.destination}`)
                        .addTo(this.mapLayerGroup);

                    const bounds = L.latLngBounds(routePoints);
                    this.mapInstance.fitBounds(bounds, { padding: [30, 30] });

                    setTimeout(() => {
                        if (this.mapInstance) {
                            this.mapInstance.invalidateSize();
                        }
                    }, 150);
                },
            };
        }
    </script>
</body>
</html>