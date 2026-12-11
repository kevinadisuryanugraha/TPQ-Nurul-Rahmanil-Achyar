<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>@yield('title') - {{ $appSettings['nama_tpq'] }}</title>
    <meta name="description" content="@yield('meta_description', $appSettings['deskripsi_tpq'])">
    <link rel="canonical" href="{{ rtrim(url()->current(), '/') . (request()->path() === '/' ? '/' : '') }}">

    <!-- Structured Data: EducationalOrganization (SEO Lokal) -->
    @php
        $ldAlamat = $sharedLanding['alamat'] ?? '';
        $ldTelp = $sharedLanding['no_telpon'] ?? '';
        $ldEmail = $sharedLanding['email'] ?? '';
        $ldInsta = $sharedLanding['instagram_url'] ?? '';
        $ldFb = $sharedLanding['facebook_url'] ?? '';
        $ldJam = $sharedLanding['jam_operasional'] ?? '';

        $ld = [
            '@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => $appSettings['nama_tpq'],
            'alternateName' => "Taman Pendidikan Al-Qur'an",
            'description' => trim($__env->yieldContent('meta_description', $appSettings['deskripsi_tpq'])),
            'url' => url('/'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $ldAlamat,
                'addressCountry' => 'ID',
            ],
        ];
        if ($ldTelp) {
            $digits = preg_replace('/[^0-9]/', '', $ldTelp);
            if (str_starts_with($digits, '62')) {
                $ld['telephone'] = '+' . $digits;
            } elseif (str_starts_with($digits, '0')) {
                $ld['telephone'] = '+62' . substr($digits, 1);
            } else {
                $ld['telephone'] = '+' . $digits;
            }
        }
        if ($ldEmail) {
            $ld['email'] = $ldEmail;
        }
        if ($ldJam) {
            $ld['openingHours'] = $ldJam;
        }
        $sameAs = array_values(array_filter([$ldInsta, $ldFb]));
        if ($sameAs) {
            $ld['sameAs'] = $sameAs;
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title') - {{ $appSettings['nama_tpq'] }}">
    <meta property="og:description" content="@yield('meta_description', $appSettings['deskripsi_tpq'])">
    <meta property="og:image" content="{{ asset($appSettings['logo_tpq']) }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title') - {{ $appSettings['nama_tpq'] }}">
    <meta property="twitter:description" content="@yield('meta_description', $appSettings['deskripsi_tpq'])">
    <meta property="twitter:image" content="{{ asset($appSettings['logo_tpq']) }}">

    <!-- Distinctive Display & Body Fonts (Bricolage Grotesque + Manrope + Amiri) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Manrope:wght@400;500;600;700;800&family=Amiri:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Manifest & Icons for PWA -->
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/images/icon-192.png">
    <meta name="theme-color" content="#022c22">

    <!-- CSS & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('reveal-ready');
        }
    </script>

    <style>
        :root {
            --tpq-emerald-deep: #022c22;
            --tpq-emerald: #064e3b;
            --tpq-gold: #d97706;
            --tpq-mist: #f8faf9;
        }
        body {
            font-family: 'Manrope', system-ui, -apple-system, sans-serif;
            background-color: var(--tpq-mist);
            color: #1f2937;
        }
        h1, h2, h3, .font-display {
            font-family: 'Bricolage Grotesque', 'Manrope', system-ui, sans-serif;
        }
        .arabic-text {
            font-family: 'Amiri', serif;
        }

        /* ── Scroll-Reveal Animations (exponential ease-out) ────────── */
        @media (prefers-reduced-motion: no-preference) {
            html.reveal-ready .reveal {
                opacity: 0;
                transform: translateY(20px);
                transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1),
                            transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            }
            html.reveal-ready .reveal.is-visible {
                opacity: 1;
                transform: translateY(0);
            }
            .reveal-delay-1 { transition-delay: 0.08s; }
            .reveal-delay-2 { transition-delay: 0.16s; }
            .reveal-delay-3 { transition-delay: 0.24s; }
            .reveal-delay-4 { transition-delay: 0.32s; }
        }

        /* ── Islamic Geometric Pattern (SVG data URI) ──────────────── */
        .pattern-islamic {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='100'%3E%3Crect width='56' height='100' fill='none'/%3E%3Cpath d='M28 66L0 50V16L28 0l28 16v34L28 66zM28 66v34' stroke='%23ffffff' stroke-width='1' fill='none' stroke-opacity='0.06'/%3E%3Cpath d='M28 0v34M0 16l28 18 28-18M0 50l28-18 28 18' stroke='%23ffffff' stroke-width='1' fill='none' stroke-opacity='0.04'/%3E%3C/svg%3E");
        }
        .pattern-islamic-light {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='100'%3E%3Crect width='56' height='100' fill='none'/%3E%3Cpath d='M28 66L0 50V16L28 0l28 16v34L28 66zM28 66v34' stroke='%23064e3b' stroke-width='1' fill='none' stroke-opacity='0.035'/%3E%3Cpath d='M28 0v34M0 16l28 18 28-18M0 50l28-18 28 18' stroke='%23064e3b' stroke-width='1' fill='none' stroke-opacity='0.025'/%3E%3C/svg%3E");
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-check-pulse,
            .animate-scale-in {
                animation: none !important;
            }
            html.scroll-smooth {
                scroll-behavior: auto;
            }
        }

        /* ── 3D Hero Model Slot (model-viewer, lazy) ───────────────── */
        .mv-slot model-viewer {
            width: 100%;
            height: 100%;
            --poster-color: transparent;
            --progress-bar-color: #f59e0b;
            background: transparent;
            touch-action: pan-y;
        }
        .mv-slot img.mv-poster {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* ── Form focus enhancement ──────────────────────────────────── */
        .input-field:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14);
        }

        /* ── Success check animation (exponential ease-out) ────────── */
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.82); }
            to   { opacity: 1; transform: scale(1); }
        }
        .animate-scale-in {
            animation: scaleIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes checkPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(5,150,105,0.28); }
            50%       { box-shadow: 0 0 0 14px rgba(5,150,105,0); }
        }
        .animate-check-pulse {
            animation: checkPulse 2.4s cubic-bezier(0.16, 1, 0.3, 1) 0.4s infinite;
        }
    </style>
    @yield('styles')
</head>
<body class="text-gray-800 antialiased bg-[#f8faf9] selection:bg-amber-400 selection:text-emerald-950"
      x-data="{ mobileMenuOpen: false, scrolled: false }"
      @scroll.window="scrolled = window.scrollY > 24">

    @php
        $navAnchor = fn (string $hash) => request()->routeIs('landing') ? $hash : route('landing') . $hash;
    @endphp

    <!-- Floating Island Navigation Bar -->
    <header class="sticky top-0 z-50 px-3 sm:px-6 pt-3 pointer-events-none" @click.outside="mobileMenuOpen = false">
        <div class="max-w-7xl mx-auto pointer-events-auto relative">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 rounded-2xl lg:rounded-full transition-all duration-500 ease-[cubic-bezier(0.32,0.72,0,1)] border"
                 :class="scrolled ? 'bg-white/95 backdrop-blur-xl border-emerald-950/10 shadow-[0_14px_34px_-12px_rgba(2,44,34,0.16)]' : 'bg-white/90 backdrop-blur-md border-emerald-950/8 shadow-[0_8px_24px_-12px_rgba(2,44,34,0.10)]'">

                <!-- Logo & Brand Name -->
                <a href="{{ route('landing') }}" class="flex items-center space-x-3 shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 rounded-full pr-2">
                    @if(!empty($appSettings['logo_tpq']) && $appSettings['logo_tpq'] !== '/images/logo-default.png')
                        <img src="{{ asset($appSettings['logo_tpq']) }}" alt="Logo {{ $appSettings['nama_tpq'] }}" class="w-9 h-9 rounded-full object-cover ring-1 ring-emerald-950/10">
                    @else
                        <span class="w-9 h-9 rounded-full bg-emerald-900 text-amber-400 flex items-center justify-center font-bold text-base" aria-hidden="true"><i class="fa-solid fa-mosque"></i></span>
                    @endif
                    <div>
                        <span class="font-display text-base sm:text-lg font-extrabold text-emerald-950 tracking-tight block leading-none">{{ $appSettings['nama_tpq'] }}</span>
                        <span class="text-[11px] text-amber-700 font-semibold block mt-0.5 leading-none">Taman Pendidikan Al-Qur'an</span>
                    </div>
                </a>

                <!-- Desktop Single-Line Navigation (5 links for clean fit at 1024px+) -->
                <nav class="hidden lg:flex items-center space-x-7" aria-label="Navigasi Utama">
                    <a href="{{ $navAnchor('#beranda') }}" class="text-sm font-semibold text-emerald-950/85 hover:text-emerald-800 transition-colors whitespace-nowrap">Beranda</a>
                    <a href="{{ $navAnchor('#program') }}" class="text-sm font-semibold text-emerald-950/85 hover:text-emerald-800 transition-colors whitespace-nowrap">Program</a>
                    <a href="{{ $navAnchor('#kurikulum-portal') }}" class="text-sm font-semibold text-emerald-950/85 hover:text-emerald-800 transition-colors whitespace-nowrap">Kurikulum</a>
                    <a href="{{ $navAnchor('#galeri') }}" class="text-sm font-semibold text-emerald-950/85 hover:text-emerald-800 transition-colors whitespace-nowrap">Galeri</a>
                    <a href="{{ $navAnchor('#kontak') }}" class="text-sm font-semibold text-emerald-950/85 hover:text-emerald-800 transition-colors whitespace-nowrap">Kontak</a>
                </nav>

                <!-- Desktop CTA Buttons (Button-in-Button trailing icon) -->
                <div class="hidden md:flex items-center space-x-2.5 shrink-0">
                    @auth('admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-emerald-50 text-emerald-900 border border-emerald-950/10 text-sm font-bold rounded-full hover:bg-emerald-100 transition-colors whitespace-nowrap">
                            <i class="fa-solid fa-toolbox mr-1.5"></i>Dashboard Admin
                        </a>
                    @elseauth('web')
                        <a href="{{ route('murid.dashboard') }}" class="px-4 py-2 bg-emerald-50 text-emerald-900 border border-emerald-950/10 text-sm font-bold rounded-full hover:bg-emerald-100 transition-colors whitespace-nowrap">
                            <i class="fa-solid fa-graduation-cap mr-1.5"></i>Dashboard Santri
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-emerald-50 text-emerald-900 border border-emerald-950/10 text-sm font-bold rounded-full hover:bg-emerald-100 transition-colors whitespace-nowrap">
                            <i class="fa-solid fa-right-to-bracket mr-1.5"></i>Login
                        </a>
                    @endauth

                    <a href="{{ route('daftar.create') }}"
                       class="group inline-flex items-center gap-2.5 pl-5 pr-1.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-bold rounded-full transition-all duration-300 ease-[cubic-bezier(0.32,0.72,0,1)] active:scale-[0.98] whitespace-nowrap">
                        <span>Daftar Sekarang</span>
                        <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center transition-transform duration-300 group-hover:translate-x-0.5" aria-hidden="true">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </span>
                    </a>
                </div>

                <!-- Mobile Animated Morph Hamburger -->
                <div class="flex items-center lg:hidden">
                    <button type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            :aria-expanded="mobileMenuOpen.toString()"
                            aria-controls="mobile-nav-drawer"
                            aria-label="Buka atau tutup menu navigasi"
                            class="relative inline-flex items-center justify-center w-11 h-11 rounded-xl text-emerald-950 hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-emerald-700 transition-colors">
                        <span class="sr-only">Menu</span>
                        <span class="w-5 h-4 relative flex flex-col justify-between items-center" aria-hidden="true">
                            <span class="w-5 h-0.5 bg-emerald-950 rounded-full transition-all duration-300 origin-center"
                                  :class="mobileMenuOpen ? 'translate-y-[7px] rotate-45' : ''"></span>
                            <span class="w-5 h-0.5 bg-emerald-950 rounded-full transition-opacity duration-200"
                                  :class="mobileMenuOpen ? 'opacity-0' : 'opacity-100'"></span>
                            <span class="w-5 h-0.5 bg-emerald-950 rounded-full transition-all duration-300 origin-center"
                                  :class="mobileMenuOpen ? '-translate-y-[7px] -rotate-45' : ''"></span>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer attached smoothly beneath the floating bar -->
            <div id="mobile-nav-drawer"
                 x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-[cubic-bezier(0.16,1,0.3,1)] duration-250"
                 x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
                 style="display: none;"
                 class="lg:hidden mt-2 rounded-2xl border border-emerald-950/10 bg-white/98 backdrop-blur-xl shadow-[0_20px_48px_-12px_rgba(2,44,34,0.22)] p-4 z-40">
                <div class="space-y-1">
                    <a href="{{ $navAnchor('#beranda') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 text-sm font-semibold rounded-xl text-emerald-950 hover:bg-emerald-50">Beranda</a>
                    <a href="{{ $navAnchor('#tentang-kami') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 text-sm font-semibold rounded-xl text-emerald-950 hover:bg-emerald-50">Tentang Kami</a>
                    <a href="{{ $navAnchor('#program') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 text-sm font-semibold rounded-xl text-emerald-950 hover:bg-emerald-50">Program Belajar</a>
                    <a href="{{ $navAnchor('#kurikulum-portal') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 text-sm font-semibold rounded-xl text-emerald-950 hover:bg-emerald-50">Kurikulum &amp; Info</a>
                    <a href="{{ $navAnchor('#galeri') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 text-sm font-semibold rounded-xl text-emerald-950 hover:bg-emerald-50">Galeri</a>
                    <a href="{{ $navAnchor('#testimoni') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 text-sm font-semibold rounded-xl text-emerald-950 hover:bg-emerald-50">Testimoni</a>
                    <a href="{{ $navAnchor('#kontak') }}" @click="mobileMenuOpen = false" class="block px-4 py-2.5 text-sm font-semibold rounded-xl text-emerald-950 hover:bg-emerald-50">Kontak</a>

                    <div class="pt-3 mt-2 border-t border-emerald-950/10 flex flex-col space-y-2.5">
                        @auth('admin')
                            <a href="{{ route('admin.dashboard') }}" class="w-full py-3 bg-emerald-50 text-emerald-900 text-center text-sm font-bold rounded-xl hover:bg-emerald-100 transition">
                                <i class="fa-solid fa-toolbox mr-1.5"></i>Dashboard Admin
                            </a>
                        @elseauth('web')
                            <a href="{{ route('murid.dashboard') }}" class="w-full py-3 bg-emerald-50 text-emerald-900 text-center text-sm font-bold rounded-xl hover:bg-emerald-100 transition">
                                <i class="fa-solid fa-graduation-cap mr-1.5"></i>Dashboard Santri
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full py-3 bg-emerald-50 text-emerald-900 text-center text-sm font-bold rounded-xl hover:bg-emerald-100 transition">
                                <i class="fa-solid fa-right-to-bracket mr-1.5"></i>Login
                            </a>
                        @endauth

                        <a href="{{ route('daftar.create') }}" class="w-full py-3 bg-amber-600 hover:bg-amber-700 text-white text-center text-sm font-bold rounded-xl transition">
                            Daftar Sekarang <i class="fa-solid fa-arrow-right ml-1.5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Content Sections -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#022c22] text-emerald-100/95 pt-16 pb-10 border-t border-emerald-900/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <!-- Branding Info -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center space-x-3">
                        @if(!empty($appSettings['logo_tpq']) && $appSettings['logo_tpq'] !== '/images/logo-default.png')
                            <img src="{{ asset($appSettings['logo_tpq']) }}" alt="Logo {{ $appSettings['nama_tpq'] }}" class="w-10 h-10 rounded-full object-cover border border-emerald-800">
                        @else
                            <span class="w-10 h-10 rounded-full bg-emerald-900 text-amber-400 flex items-center justify-center font-bold text-lg" aria-hidden="true"><i class="fa-solid fa-mosque"></i></span>
                        @endif
                        <span class="font-display text-xl font-extrabold text-white tracking-tight">{{ $appSettings['nama_tpq'] }}</span>
                    </div>
                    <p class="text-sm text-emerald-100/80 max-w-sm leading-relaxed">
                        {{ $appSettings['deskripsi_tpq'] }}
                    </p>
                    <div class="flex items-center space-x-3 pt-2">
                        @if(!empty($sharedLanding['instagram_url']))
                            <a href="{{ $sharedLanding['instagram_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $appSettings['nama_tpq'] }}" class="w-10 h-10 rounded-full bg-emerald-900/70 hover:bg-amber-500 hover:text-emerald-950 flex items-center justify-center text-base transition-colors">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        @endif
                        @if(!empty($sharedLanding['facebook_url']))
                            <a href="{{ $sharedLanding['facebook_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook {{ $appSettings['nama_tpq'] }}" class="w-10 h-10 rounded-full bg-emerald-900/70 hover:bg-amber-500 hover:text-emerald-950 flex items-center justify-center text-base transition-colors">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                        @endif
                        @if(!empty($sharedLanding['email']))
                            <a href="mailto:{{ $sharedLanding['email'] }}" aria-label="Email {{ $appSettings['nama_tpq'] }}" class="w-10 h-10 rounded-full bg-emerald-900/70 hover:bg-amber-500 hover:text-emerald-950 flex items-center justify-center text-base transition-colors">
                                <i class="fa-solid fa-envelope"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Navigation Quick links -->
                <div class="md:col-span-3 space-y-4">
                    <h4 class="text-sm font-bold text-white tracking-wide">Tautan Cepat</h4>
                    <ul class="space-y-2.5 text-sm text-emerald-100/85">
                        <li><a href="{{ $navAnchor('#beranda') }}" class="hover:text-amber-300 transition-colors">Beranda</a></li>
                        <li><a href="{{ $navAnchor('#tentang-kami') }}" class="hover:text-amber-300 transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ $navAnchor('#program') }}" class="hover:text-amber-300 transition-colors">Program Belajar</a></li>
                        <li><a href="{{ $navAnchor('#kurikulum-portal') }}" class="hover:text-amber-300 transition-colors">Kurikulum &amp; Info</a></li>
                        <li><a href="{{ $navAnchor('#galeri') }}" class="hover:text-amber-300 transition-colors">Galeri Kegiatan</a></li>
                        <li><a href="{{ $navAnchor('#testimoni') }}" class="hover:text-amber-300 transition-colors">Testimoni Wali</a></li>
                    </ul>
                </div>

                <!-- Contacts info -->
                <div class="md:col-span-4 space-y-4">
                    <h4 class="text-sm font-bold text-white tracking-wide">Kontak &amp; Alamat</h4>
                    <p class="text-sm text-emerald-100/85 leading-relaxed">
                        <i class="fa-solid fa-map-location-dot text-amber-400 mr-1.5"></i>
                        {{ $sharedLanding['alamat'] ?? '' }}
                    </p>
                    <p class="text-sm text-emerald-100/85">
                        <i class="fa-solid fa-clock text-amber-400 mr-1.5"></i>
                        {{ $sharedLanding['jam_operasional'] ?? '' }}
                    </p>
                    <div class="pt-2 flex flex-wrap gap-3">
                        <a href="{{ route('daftar.create') }}" class="inline-flex items-center text-sm text-amber-300 hover:text-amber-200 font-bold transition-colors">
                            Daftar Sekarang <i class="fa-solid fa-user-plus ml-1.5"></i>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center text-sm text-emerald-200 hover:text-white font-semibold transition-colors">
                            Login Portal LMS <i class="fa-solid fa-arrow-right-to-bracket ml-1.5"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer copyright -->
            <div class="border-t border-emerald-900/70 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-emerald-100/80">
                <p>&copy; {{ date('Y') }} {{ $appSettings['nama_tpq'] }}. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    <span>Tahun Ajaran: {{ $appSettings['tahun_ajaran'] }}</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .catch(() => {});
            });
        }
    </script>

    <!-- Scroll-Reveal Observer with safety fallback -->
    <script>
        (function () {
            const items = document.querySelectorAll('.reveal');
            if (!items.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                items.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver(
                (entries) => entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        observer.unobserve(e.target);
                    }
                }),
                { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
            );
            items.forEach(el => observer.observe(el));

            setTimeout(() => {
                items.forEach(el => el.classList.add('is-visible'));
            }, 2500);
        })();
    </script>

    @yield('scripts')
</body>
</html>
