<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#022c22">
    <title>@yield('title') - Admin LMS TPQ</title>
    <!-- Fonts (Bricolage Grotesque + Manrope + Amiri - konsisten dengan landing) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Manrope:wght@400;500;600;700;800&family=Amiri:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Manrope', system-ui, -apple-system, sans-serif;
            background-color: #f8faf9;
        }
        h1, h2, h3, .font-display {
            font-family: 'Bricolage Grotesque', 'Manrope', system-ui, sans-serif;
        }
        .arabic-text {
            font-family: 'Amiri', serif;
        }
        /* Sidebar nav item aktif: indikator amber kiri */
        .nav-item {
            position: relative;
            transition: background-color .18s ease, color .18s ease;
        }
        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 6px;
            bottom: 6px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: #d97706;
            opacity: 0;
            transition: opacity .18s ease;
        }
        .nav-item.is-active::before { opacity: 1; }
        .nav-item.is-active {
            background: rgba(255,255,255,0.10);
            color: #fff;
            font-weight: 700;
        }
        /* Scrollbar halus untuk nav */
        .nav-scroll::-webkit-scrollbar { width: 6px; }
        .nav-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.14); border-radius: 999px; }
        .nav-scroll::-webkit-scrollbar-track { background: transparent; }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col md:flex-row antialiased selection:bg-amber-400 selection:text-emerald-950" x-data="{ sidebarOpen: false }">

    <!-- ============ MOBILE TOP BAR ============ -->
    <div class="md:hidden sticky top-0 z-30 bg-[#022c22] text-white px-4 py-3 flex items-center justify-between shadow-lg">
        <div class="flex items-center gap-2.5">
            @if(!empty($appSettings['logo_tpq']) && $appSettings['logo_tpq'] !== '/images/logo-default.png')
                <img src="{{ $appSettings['logo_tpq'] }}" alt="Logo" class="w-8 h-8 rounded-full object-cover border border-amber-400/60">
            @else
                <span class="w-8 h-8 rounded-lg bg-white/10 border border-amber-400/40 text-amber-400 flex items-center justify-center text-base"><i class="fa-solid fa-mosque"></i></span>
            @endif
            <div class="leading-tight">
                <span class="font-display font-bold text-[13px] tracking-tight block">{{ $appSettings['nama_tpq'] }}</span>
                <span class="text-[9px] text-amber-400 font-bold uppercase tracking-[0.12em]">Panel Pengurus</span>
            </div>
        </div>
        <button type="button" @click="sidebarOpen = true" aria-label="Buka menu navigasi" class="w-10 h-10 rounded-xl text-emerald-100 hover:bg-white/10 active:bg-white/20 flex items-center justify-center transition">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <!-- ============ MOBILE DRAWER BACKDROP ============ -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-[#022c22]/60 backdrop-blur-[2px] md:hidden" style="display: none;">
    </div>

    <!-- ============ SIDEBAR (fixed shell) ============ -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-[#022c22] text-emerald-100 flex flex-col transform transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] md:translate-x-0 md:static md:inset-auto md:z-auto md:sticky md:top-0 md:h-dvh"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        <!-- Brand -->
        <div class="shrink-0 px-5 pt-5 pb-4 border-b border-white/8 flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
                @if(!empty($appSettings['logo_tpq']) && $appSettings['logo_tpq'] !== '/images/logo-default.png')
                    <img src="{{ $appSettings['logo_tpq'] }}" alt="Logo" class="w-9 h-9 rounded-full object-cover border border-amber-400/60 shrink-0">
                @else
                    <span class="w-9 h-9 rounded-xl bg-white/10 border border-amber-400/40 text-amber-400 flex items-center justify-center text-lg shrink-0"><i class="fa-solid fa-mosque"></i></span>
                @endif
                <div class="min-w-0 leading-tight">
                    <h2 class="font-display text-white font-bold text-[13px] tracking-tight truncate">{{ $appSettings['nama_tpq'] }}</h2>
                    <span class="text-[9px] text-amber-400 font-bold uppercase tracking-[0.12em]">Panel Pengurus</span>
                </div>
            </div>
            <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu" class="md:hidden w-8 h-8 rounded-lg text-emerald-300 hover:text-white hover:bg-white/10 flex items-center justify-center transition shrink-0">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Nav (scroll independen) -->
        <nav class="nav-scroll flex-1 px-3 py-3 space-y-0.5 overflow-y-auto text-sm">
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-chart-line w-4 text-center text-[13px]" aria-hidden="true"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('admin.murid.index') }}" class="nav-item {{ request()->routeIs('admin.murid.*') || request()->routeIs('admin.level.index') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-graduation-cap w-4 text-center text-[13px]" aria-hidden="true"></i><span>Data Santri & Level</span>
            </a>
            <a href="{{ route('admin.absensi.index') }}" class="nav-item {{ request()->routeIs('admin.absensi.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-clipboard-user w-4 text-center text-[13px]" aria-hidden="true"></i><span>Input Absensi</span>
            </a>
            <a href="{{ route('admin.penilaian.index') }}" class="nav-item {{ request()->routeIs('admin.penilaian.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-star w-4 text-center text-[13px]" aria-hidden="true"></i><span>Penilaian (4 Domain)</span>
            </a>

            <p class="px-3 pt-5 pb-2 text-[9px] font-bold uppercase tracking-[0.14em] text-emerald-100/40">Manajemen Konten</p>
            <a href="{{ route('admin.konten.doa.index') }}" class="nav-item {{ request()->routeIs('admin.konten.doa.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-hands-praying w-4 text-center text-[13px]" aria-hidden="true"></i><span>Doa-Doa</span>
            </a>
            <a href="{{ route('admin.konten.hadist.index') }}" class="nav-item {{ request()->routeIs('admin.konten.hadist.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-book-quran w-4 text-center text-[13px]" aria-hidden="true"></i><span>Hadist</span>
            </a>
            <a href="{{ route('admin.konten.cerita.index') }}" class="nav-item {{ request()->routeIs('admin.konten.cerita.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-feather-pointed w-4 text-center text-[13px]" aria-hidden="true"></i><span>Cerita Kisah</span>
            </a>
            <a href="{{ route('admin.konten.panduan.index') }}" class="nav-item {{ request()->routeIs('admin.konten.panduan.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-compass w-4 text-center text-[13px]" aria-hidden="true"></i><span>Panduan Praktik</span>
            </a>
            <a href="{{ route('admin.konten.flashcard.index') }}" class="nav-item {{ request()->routeIs('admin.konten.flashcard.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-clone w-4 text-center text-[13px]" aria-hidden="true"></i><span>Flashcards</span>
            </a>

            <p class="px-3 pt-5 pb-2 text-[9px] font-bold uppercase tracking-[0.14em] text-emerald-100/40">Operasional</p>
            <a href="{{ route('admin.pengumuman.index') }}" class="nav-item {{ request()->routeIs('admin.pengumuman.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-bullhorn w-4 text-center text-[13px]" aria-hidden="true"></i><span>Kirim Pengumuman</span>
            </a>
            <a href="{{ route('admin.laporan.index') }}" class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-file-invoice w-4 text-center text-[13px]" aria-hidden="true"></i><span>Laporan & Rapor</span>
            </a>

            <p class="px-3 pt-5 pb-2 text-[9px] font-bold uppercase tracking-[0.14em] text-emerald-100/40">CMS Landing Page</p>
            <a href="{{ route('admin.landing.pendaftaran.index') }}" class="nav-item {{ request()->routeIs('admin.landing.pendaftaran.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-id-card-clip w-4 text-center text-[13px]" aria-hidden="true"></i><span>Pendaftaran PSB</span>
            </a>
            <a href="{{ route('admin.landing.galeri.index') }}" class="nav-item {{ request()->routeIs('admin.landing.galeri.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-images w-4 text-center text-[13px]" aria-hidden="true"></i><span>Galeri Foto</span>
            </a>
            <a href="{{ route('admin.landing.testimoni.index') }}" class="nav-item {{ request()->routeIs('admin.landing.testimoni.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-comments w-4 text-center text-[13px]" aria-hidden="true"></i><span>Testimoni Wali</span>
            </a>
            <a href="{{ route('admin.landing.pengurus.index') }}" class="nav-item {{ request()->routeIs('admin.landing.pengurus.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-users-gear w-4 text-center text-[13px]" aria-hidden="true"></i><span>Struktur Pengurus</span>
            </a>
            <a href="{{ route('admin.landing.pengaturan.edit') }}" class="nav-item {{ request()->routeIs('admin.landing.pengaturan.*') ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-xl text-emerald-100/80 hover:text-white hover:bg-white/5">
                <i class="fa-solid fa-sliders w-4 text-center text-[13px]" aria-hidden="true"></i><span>Pengaturan Landing</span>
            </a>

            @if(auth()->guard('admin')->user()->isSuperadmin())
                <div class="pt-5 mt-1 border-t border-white/8">
                    <a href="{{ route('superadmin.dashboard', ['panel' => 'superadmin']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-amber-300 font-semibold hover:bg-white/5 hover:text-amber-200 transition">
                        <i class="fa-solid fa-shield-halved w-4 text-center text-[13px]" aria-hidden="true"></i><span>Panel Superadmin</span>
                    </a>
                </div>
            @endif
        </nav>

        <!-- User footer -->
        <div class="shrink-0 p-3 border-t border-white/8">
            <div class="flex items-center justify-between gap-2 rounded-2xl bg-white/5 ring-1 ring-white/10 p-2.5">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#d97706] text-white flex items-center justify-center font-bold text-sm shrink-0">
                        {{ strtoupper(substr(auth()->guard('admin')->user()->nama, 0, 1)) }}
                    </div>
                    <div class="min-w-0 leading-tight">
                        <p class="text-white text-xs font-bold truncate">{{ auth()->guard('admin')->user()->nama }}</p>
                        <span class="text-[10px] text-emerald-100/60 font-medium">Ustadz/Pengurus</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" title="Keluar Aplikasi" aria-label="Keluar aplikasi" class="w-9 h-9 shrink-0 rounded-xl text-emerald-100/70 hover:text-white hover:bg-rose-500/80 transition flex items-center justify-center">
                        <i class="fa-solid fa-right-from-bracket text-[13px]"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- ============ MAIN SHELL (scroll independen) ============ -->
    <main class="flex-1 flex flex-col min-w-0 md:h-dvh md:overflow-hidden">
        <!-- Topbar -->
        <header class="shrink-0 bg-white/85 backdrop-blur border-b border-emerald-950/8 px-5 sm:px-7 py-3.5 flex items-center justify-between gap-4 z-10">
            <div class="flex items-center gap-3 min-w-0">
                <h1 class="font-display text-lg font-bold text-emerald-950 tracking-tight truncate">@yield('page_title', 'LMS TPQ')</h1>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-emerald-900 bg-[#f8faf9] px-3 py-1.5 rounded-full ring-1 ring-emerald-950/10">
                    <i class="fa-solid fa-calendar-days text-[10px] text-amber-600" aria-hidden="true"></i> TA {{ $appSettings['tahun_ajaran'] }}
                </span>
                <span class="hidden lg:flex items-center text-xs text-emerald-900/70 font-medium px-3 py-1.5 rounded-full bg-[#f8faf9] ring-1 ring-emerald-950/10" aria-hidden="true">
                    {{ now()->translatedFormat('l, d M Y') }}
                </span>
            </div>
        </header>

        <!-- Content (scroll independen) -->
        <div class="flex-1 md:overflow-y-auto px-5 sm:px-7 py-6">
            <div class="max-w-7xl mx-auto">
                <!-- Toast -->
                @if (session('success'))
                    <div x-data x-show="true" x-transition.opacity.duration.300ms class="mb-5 p-3.5 bg-white border border-emerald-200/70 rounded-2xl shadow-[0_2px_10px_-4px_rgba(2,44,34,0.12)] text-sm text-emerald-900 flex items-center gap-3">
                        <span class="w-8 h-8 shrink-0 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center"><i class="fa-solid fa-check text-xs" aria-hidden="true"></i></span>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div x-data x-show="true" x-transition.opacity.duration.300ms class="mb-5 p-3.5 bg-white border border-rose-200/70 rounded-2xl shadow-[0_2px_10px_-4px_rgba(159,18,57,0.12)] text-sm text-rose-800 flex items-center gap-3">
                        <span class="w-8 h-8 shrink-0 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center"><i class="fa-solid fa-xmark text-xs" aria-hidden="true"></i></span>
                        <span class="font-semibold">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>

    @livewireScripts
</body>
</html>
