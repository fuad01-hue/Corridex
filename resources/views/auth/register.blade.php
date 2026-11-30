<x-guest-layout>
    <style>
        @keyframes vesselSway {
            0%, 100% {
                transform: translate3d(0px, 0px, 0) rotate(-0.8deg);
            }
            50% {
                transform: translate3d(8px, -4px, 0) rotate(0.9deg);
            }
        }

        @keyframes vesselDepart {
            0% {
                transform: translate3d(8px, -2px, 0) scale(1);
                opacity: 1;
            }
            100% {
                transform: translate3d(64px, -2px, 0) scale(1.03);
                opacity: 0.92;
            }
        }

        @keyframes wakeRipple {
            0% {
                transform: translate3d(0px, 0px, 0) scaleX(0.9);
                opacity: 0.75;
            }
            100% {
                transform: translate3d(-16px, 0px, 0) scaleX(1.2);
                opacity: 0.15;
            }
        }

        @keyframes waveScroll {
            0% {
                transform: translate3d(0px, 0px, 0);
            }
            100% {
                transform: translate3d(-50%, 0px, 0);
            }
        }

        @keyframes radarPulse {
            0% {
                transform: scale(0.9);
                opacity: 0.85;
            }
            100% {
                transform: scale(2.3);
                opacity: 0;
            }
        }

        .vessel-idle {
            animation: vesselSway 5.4s ease-in-out infinite;
            transform-box: fill-box;
            transform-origin: center bottom;
            will-change: transform;
        }

        .vessel-departing {
            animation: vesselDepart 0.85s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            transform-box: fill-box;
            transform-origin: center bottom;
            will-change: transform, opacity;
        }

        .wake-idle {
            animation: wakeRipple 2.4s ease-out infinite;
            transform-box: fill-box;
            transform-origin: right center;
            will-change: transform, opacity;
        }

        .wake-departing {
            transform: scaleX(1.85) translate3d(-12px, 0px, 0);
            opacity: 0.95;
            transition: transform 0.6s ease-out, opacity 0.6s ease-out;
        }

        .wave-flow {
            animation: waveScroll 9s linear infinite;
            will-change: transform;
        }

        .radar-ping {
            animation: radarPulse 2.2s cubic-bezier(0, 0, 0.2, 1) infinite;
            transform-box: fill-box;
            transform-origin: center;
        }

        @media (prefers-reduced-motion: reduce) {
            .vessel-idle,
            .vessel-departing,
            .wake-idle,
            .wave-flow,
            .radar-ping {
                animation: none !important;
                transform: none !important;
                opacity: 1 !important;
            }
        }
    </style>

    <div x-data="{ submitting: false }" class="min-h-screen w-full relative flex flex-col bg-slate-50 dark:bg-[#070B12] text-slate-900 dark:text-slate-100 transition-colors duration-200 overflow-x-hidden">
        <!-- Bright Ocean-Blue Maritime Wave Header Background -->
        <div class="relative bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-700 dark:from-[#081529] dark:via-[#0B2242] dark:to-[#0A1628] text-white pb-28 pt-6 overflow-hidden">
            <!-- Subtle Glows & Grid -->
            <div class="absolute -top-24 -left-24 w-80 h-80 bg-cyan-300/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-10 right-0 w-96 h-96 bg-sky-300/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="pointer-events-none absolute inset-0 opacity-15"
                 style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.35) 1px, transparent 0); background-size: 26px 26px;">
            </div>

            <!-- Top Navigation Bar -->
            <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/15 backdrop-blur-md border border-white/25 shadow-lg group-hover:scale-105 transition p-2">
                        <img src="{{ asset('images/logo-white.png') }}" alt="CX Logo" class="w-full h-auto object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-extrabold tracking-tight text-white leading-none">CORRIDEX</span>
                            <span class="px-2 py-0.5 text-[9px] font-mono font-bold uppercase tracking-widest rounded-full bg-white/15 text-sky-100 border border-white/25">ENGINE</span>
                        </div>
                        <span class="text-[10px] text-sky-100/90 mt-0.5 block font-medium">Multi-Corridor Freight Visibility</span>
                    </div>
                </a>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="toggleTheme()" aria-label="Toggle visual theme" title="Toggle Light / Dark mode" class="p-2 text-white/90 hover:text-white rounded-lg border border-white/25 bg-white/10 hover:bg-white/20 backdrop-blur-md transition focus:outline-none">
                        <svg class="w-4 h-4 text-amber-300 hidden dark:block" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                        </svg>
                        <svg class="w-4 h-4 text-white block dark:hidden" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                        </svg>
                    </button>

                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/95 hover:text-white transition px-3 py-2 rounded-lg border border-white/25 bg-white/10 hover:bg-white/20 backdrop-blur-md">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Homepage</span>
                    </a>
                </div>
            </div>

            <!-- Hero Header + Realistic Container Vessel & Wave Animation -->
            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4 flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="text-center lg:text-left space-y-2 max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold bg-white/15 text-sky-50 border border-white/25 backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span>Maritime Command &amp; Telemetry</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                        Create Your Corridex Account
                    </h1>
                    <p class="text-xs sm:text-sm text-sky-100/90 leading-relaxed">
                        Register to coordinate freight corridors, access shipment workspaces, and receive live SLA alerts.
                    </p>
                </div>

                <!-- Realistic Container Vessel Card -->
                <div class="w-full max-w-sm rounded-2xl bg-slate-950/35 backdrop-blur-md border border-white/15 p-3.5 shadow-2xl shrink-0 overflow-hidden">
                    <div class="flex items-center justify-between text-[10px] font-mono text-sky-100/85 mb-1.5">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            AIS LIVE - IDJKT to NLRTM
                        </span>
                        <span class="px-2 py-0.5 rounded bg-white/10 text-cyan-200">21.4 KTS</span>
                    </div>

                    <svg class="w-full h-28 drop-shadow-xl overflow-visible" viewBox="0 0 360 135" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="hullDarkGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#1e293b" />
                                <stop offset="100%" stop-color="#0f172a" />
                            </linearGradient>
                            <linearGradient id="seaSurfaceGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.35" />
                                <stop offset="100%" stop-color="#0284c7" stop-opacity="0.7" />
                            </linearGradient>
                        </defs>

                        <!-- Radar Waypoint Indicator -->
                        <circle cx="312" cy="24" r="4" fill="#34d399" />
                        <circle cx="312" cy="24" r="8" stroke="#34d399" stroke-opacity="0.6" class="radar-ping" />
                        <text x="322" y="27" fill="rgba(224,242,254,0.85)" font-size="8.5" font-family="monospace">SLA OK</text>

                        <!-- Container Vessel Group -->
                        <g :class="submitting ? 'vessel-departing' : 'vessel-idle'">
                            <!-- Wake Ripples Behind Stern -->
                            <g :class="submitting ? 'wake-departing' : 'wake-idle'">
                                <path d="M46 92 Q26 88 10 91" stroke="#e0f2fe" stroke-width="2" stroke-linecap="round" />
                                <path d="M52 98 Q28 95 6 99" stroke="#7dd3fc" stroke-width="2" stroke-linecap="round" />
                            </g>

                            <!-- Lower Container Tier -->
                            <rect x="64" y="64" width="28" height="13" rx="2" fill="#10b981" />
                            <rect x="96" y="64" width="28" height="13" rx="2" fill="#f59e0b" />
                            <rect x="128" y="64" width="28" height="13" rx="2" fill="#0ea5e9" />
                            <rect x="160" y="64" width="28" height="13" rx="2" fill="#6366f1" />
                            <rect x="192" y="64" width="28" height="13" rx="2" fill="#ef4444" />

                            <!-- Upper Container Tier -->
                            <rect x="72" y="49" width="28" height="13" rx="2" fill="#38bdf8" />
                            <rect x="104" y="49" width="28" height="13" rx="2" fill="#f97316" />
                            <rect x="136" y="49" width="28" height="13" rx="2" fill="#14b8a6" />
                            <rect x="168" y="49" width="28" height="13" rx="2" fill="#a855f7" />

                            <!-- Superstructure / Bridge -->
                            <rect x="234" y="42" width="32" height="35" rx="2.5" fill="#f8fafc" />
                            <rect x="239" y="47" width="22" height="7" rx="1.5" fill="#0f172a" />
                            <rect x="244" y="33" width="12" height="9" rx="1.5" fill="#e2e8f0" />
                            <line x1="250" y1="23" x2="250" y2="33" stroke="#e2e8f0" stroke-width="1.8" />
                            <circle cx="250" cy="21" r="2.2" fill="#38bdf8" />

                            <!-- Hull & Red Waterline -->
                            <path d="M44 77 H306 L284 100 H60 L44 77 Z" fill="url(#hullDarkGrad)" stroke="#94a3b8" stroke-opacity="0.45" />
                            <path d="M56 94 H289 L284 100 H60 L56 94 Z" fill="#ef4444" />
                            <circle cx="262" cy="86" r="2" fill="#7dd3fc" />
                            <circle cx="271" cy="86" r="2" fill="#7dd3fc" />
                            <circle cx="280" cy="86" r="2" fill="#7dd3fc" />
                        </g>

                        <!-- Scrolling Ocean Waves -->
                        <g class="wave-flow">
                            <path d="M0 104 Q22 98 44 104 T88 104 T132 104 T176 104 T220 104 T264 104 T308 104 T352 104 T396 104 T440 104 T484 104 T528 104 T572 104 T616 104 T660 104 T720 104 V135 H0 Z" fill="url(#seaSurfaceGrad)" />
                            <path d="M0 108 Q22 103 44 108 T88 108 T132 108 T176 108 T220 108 T264 108 T308 108 T352 108 T396 108 T440 108 T484 108 T528 108 T572 108 T616 108 T660 108 T720 108" stroke="#e0f2fe" stroke-opacity="0.55" stroke-width="1.8" />
                        </g>
                    </svg>
                </div>
            </div>

            <!-- Ocean Wave Bottom Divider SVG -->
            <svg class="absolute bottom-0 left-0 w-full h-14 text-slate-50 dark:text-[#070B12] fill-current pointer-events-none" viewBox="0 0 1440 80" preserveAspectRatio="none">
                <path d="M0,32 C240,78 480,0 720,42 C960,84 1200,12 1440,48 L1440,80 L0,80 Z"></path>
            </svg>
        </div>

        <!-- Centered Clean Register Card -->
        <div class="relative z-20 -mt-16 flex-1 flex flex-col items-center px-4 pb-12">
            <div class="w-full max-w-md bg-white dark:bg-[#0B111A] rounded-2xl shadow-2xl shadow-slate-900/10 dark:shadow-black/50 border border-slate-200 dark:border-slate-800 p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">Account Registration</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Fill in your details below to create a new account.</p>
                </div>

                @if($errors->any())
                    <div class="mb-4 text-xs font-semibold text-red-700 dark:text-red-400 bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 p-3 rounded-lg">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" @submit="submitting = true" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label for="name" class="block font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Full Name
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                   placeholder="Your full name"
                                   class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700/80 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-xs focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 focus:outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Work Email Address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                   placeholder="name@company.com"
                                   class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700/80 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-xs focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 focus:outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                   placeholder="Create a strong password"
                                   class="w-full pl-9 pr-10 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700/80 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-xs focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 focus:outline-none transition">
                            <button type="button" onclick="togglePasswordVisibility('password', 'eye-icon-1')" aria-label="Toggle password view" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 transition">
                                <svg id="eye-icon-1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Confirm Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                   placeholder="Repeat your password"
                                   class="w-full pl-9 pr-10 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700/80 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 text-xs focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 focus:outline-none transition">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'eye-icon-2')" aria-label="Toggle confirm password view" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 transition">
                                <svg id="eye-icon-2" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-1">
                        <button type="submit" id="submit-btn" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-sky-600/20 transition-all text-xs focus:ring-2 focus:ring-sky-400 focus:outline-none">
                            <span>Create Account</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="mt-5 pt-4 border-t border-slate-200 dark:border-slate-800 text-center space-y-2">
                    <div class="text-xs text-slate-500 dark:text-slate-400">
                        <span>Already have an account?</span>
                        <a href="{{ route('login') }}" class="font-semibold text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 transition ml-1">
                            Sign In &rarr;
                        </a>
                    </div>
                    <div>
                        <a href="{{ url('/#public-tracking') }}" class="text-[11px] text-slate-500 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 transition inline-flex items-center gap-1">
                            <span>Or track a shipment without an account</span>
                        </a>
                    </div>
                </div>
            </div>

            <p class="mt-6 text-[11px] text-slate-500 dark:text-slate-400 text-center">
                &copy; {{ date('Y') }} Corridex - Multi-Corridor Freight Visibility Engine
            </p>
        </div>
    </div>

    <script>
    function togglePasswordVisibility(inputId, iconId) {
        const passInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        if (!passInput || !eyeIcon) return;

        if (passInput.type === 'password') {
            passInput.type = 'text';
            eyeIcon.classList.add('text-sky-500');
        } else {
            passInput.type = 'password';
            eyeIcon.classList.remove('text-sky-500');
        }
    }
    </script>
</x-guest-layout>