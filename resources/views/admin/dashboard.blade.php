@extends('layouts.admin')

@section('title', 'Dashboard Pengurus')
@section('page_title', 'Ringkasan Aktivitas Hari Ini')

@php
    $pctPresent = $totalSantri > 0 ? (int) round($presentToday / $totalSantri * 100) : 0;
    $maxLevel = $levels->max('users_count') ?? 0;
@endphp

@section('content')
<div class="space-y-6">

    <!-- ===== Stat Cards (metric + delta + aksi) ===== -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Hadir Hari Ini -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05),0_8px_24px_-12px_rgba(2,44,34,0.12)] p-5 hover:shadow-[0_2px_6px_rgba(2,44,34,0.08),0_12px_28px_-12px_rgba(2,44,34,0.18)] hover:-translate-y-0.5 transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-1 rounded-full uppercase tracking-wider">
                    <i class="fa-solid fa-clipboard-user text-[9px]" aria-hidden="true"></i> Hadir Hari Ini
                </span>
                <span class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-base" aria-hidden="true">
                    <i class="fa-solid fa-clipboard-user"></i>
                </span>
            </div>
            <div class="mt-3 flex items-end gap-2">
                <span class="font-display text-4xl font-extrabold text-emerald-950 tracking-tight leading-none">{{ $presentToday }}</span>
                <span class="text-sm font-semibold text-emerald-900/50 pb-0.5">/ {{ $totalSantri }} santri</span>
            </div>
            <div class="mt-3 flex items-center gap-2">
                <div class="flex-1 h-1.5 rounded-full bg-emerald-950/8 overflow-hidden" role="img" aria-label="Persentase kehadiran {{ $pctPresent }} persen">
                    <div class="h-full rounded-full bg-emerald-600" style="width: {{ min($pctPresent, 100) }}%"></div>
                </div>
                <span class="text-xs font-bold text-emerald-700">{{ $pctPresent }}%</span>
            </div>
            <a href="{{ route('admin.absensi.index') }}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:gap-2.5 transition-all">
                Lihat absensi <i class="fa-solid fa-arrow-right text-[9px]" aria-hidden="true"></i>
            </a>
        </div>

        <!-- Belum Diabsen -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05),0_8px_24px_-12px_rgba(2,44,34,0.12)] p-5 hover:shadow-[0_2px_6px_rgba(2,44,34,0.08),0_12px_28px_-12px_rgba(2,44,34,0.18)] hover:-translate-y-0.5 transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-amber-800 bg-amber-50 px-2 py-1 rounded-full uppercase tracking-wider">
                    <i class="fa-solid fa-user-slash text-[9px]" aria-hidden="true"></i> Belum Diabsen
                </span>
                <span class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-base" aria-hidden="true">
                    <i class="fa-solid fa-user-slash"></i>
                </span>
            </div>
            <div class="mt-3 flex items-end gap-2">
                <span class="font-display text-4xl font-extrabold {{ $absentNotInputToday > 0 ? 'text-amber-700' : 'text-emerald-950' }} tracking-tight leading-none">{{ $absentNotInputToday }}</span>
                <span class="text-sm font-semibold text-emerald-900/50 pb-0.5">santri</span>
            </div>
            <div class="mt-3 text-xs font-medium {{ $absentNotInputToday > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                @if($absentNotInputToday > 0)
                    <i class="fa-solid fa-triangle-exclamation text-[10px] mr-1" aria-hidden="true"></i> Perlu input absensi sesi ini
                @else
                    <i class="fa-solid fa-circle-check text-[10px] mr-1" aria-hidden="true"></i> Absensi lengkap hari ini
                @endif
            </div>
            <a href="{{ route('admin.absensi.create') }}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 hover:text-amber-800 hover:gap-2.5 transition-all">
                Input absensi <i class="fa-solid fa-arrow-right text-[9px]" aria-hidden="true"></i>
            </a>
        </div>

        <!-- Total Santri -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05),0_8px_24px_-12px_rgba(2,44,34,0.12)] p-5 hover:shadow-[0_2px_6px_rgba(2,44,34,0.08),0_12px_28px_-12px_rgba(2,44,34,0.18)] hover:-translate-y-0.5 transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-emerald-900 bg-[#f8faf9] px-2 py-1 rounded-full uppercase tracking-wider ring-1 ring-emerald-950/10">
                    <i class="fa-solid fa-graduation-cap text-[9px]" aria-hidden="true"></i> Total Santri Aktif
                </span>
                <span class="w-10 h-10 shrink-0 rounded-xl bg-[#f8faf9] ring-1 ring-emerald-950/10 text-emerald-900 flex items-center justify-center text-base" aria-hidden="true">
                    <i class="fa-solid fa-graduation-cap"></i>
                </span>
            </div>
            <div class="mt-3 flex items-end gap-2">
                <span class="font-display text-4xl font-extrabold text-emerald-950 tracking-tight leading-none">{{ $totalSantri }}</span>
                <span class="text-sm font-semibold text-emerald-900/50 pb-0.5">santri</span>
            </div>
            <div class="mt-3 text-xs font-medium text-emerald-900/60">
                <i class="fa-solid fa-layer-group text-[10px] mr-1" aria-hidden="true"></i> Tersebar di {{ $levels->count() }} jenjang level
            </div>
            <a href="{{ route('admin.murid.index') }}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:gap-2.5 transition-all">
                Kelola santri <i class="fa-solid fa-arrow-right text-[9px]" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <!-- ===== Reminder + Pengumuman ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Reminder Penilaian (2/3) -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05)] overflow-hidden lg:col-span-2">
            <div class="px-5 py-4 border-b border-emerald-950/8 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="font-display text-base font-bold text-emerald-950 tracking-tight">Reminder Penilaian</h3>
                    <p class="text-xs text-emerald-900/50 mt-0.5">Santri yang belum menerima penilaian dalam 7 hari terakhir.</p>
                </div>
                <a href="{{ route('admin.penilaian.index') }}" class="shrink-0 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-3 py-2 rounded-full transition min-h-9 items-center">
                    Buka Penilaian
                </a>
            </div>

            <div class="divide-y divide-emerald-950/6">
                @if($reminderSantri->isEmpty())
                    <div class="p-10 text-center">
                        <span class="w-12 h-12 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-3"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                        <p class="text-sm font-semibold text-emerald-900/60">Hebat! Semua santri sudah dinilai dalam 7 hari terakhir.</p>
                    </div>
                @else
                    @foreach($reminderSantri as $santri)
                        <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-[#f8faf9] transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 shrink-0 rounded-full bg-emerald-50 text-emerald-800 flex items-center justify-center font-bold text-xs ring-1 ring-emerald-950/8">
                                    {{ strtoupper(substr($santri->nama_panggilan, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-emerald-950 leading-none truncate">{{ $santri->nama_lengkap }}</h4>
                                    <span class="inline-block mt-1 text-[10px] font-semibold text-emerald-900/60 bg-[#f8faf9] ring-1 ring-emerald-950/8 px-2 py-0.5 rounded-full">Level: {{ $santri->currentLevel->nama }}</span>
                                </div>
                            </div>
                            <a href="{{ route('admin.penilaian.baca', ['user_id' => $santri->id]) }}" class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#d97706] hover:bg-[#b45309] text-white rounded-full text-xs font-bold shadow-sm transition min-h-9">
                                <i class="fa-solid fa-plus text-[10px]" aria-hidden="true"></i> Nilai
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Pengumuman Terkini (1/3) -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05)] p-5 flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-display text-base font-bold text-emerald-950 tracking-tight">Pengumuman Terkini</h3>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm" aria-hidden="true"><i class="fa-solid fa-bullhorn"></i></span>
            </div>

            @if(!$latestAnnouncement)
                <div class="flex-1 flex items-center justify-center p-6 text-center border border-dashed border-emerald-950/15 rounded-2xl bg-[#f8faf9]">
                    <p class="text-xs font-medium text-emerald-900/50">Tidak ada pengumuman aktif hari ini.</p>
                </div>
            @else
                <div class="flex-1 space-y-2">
                    <h4 class="text-sm font-bold text-emerald-950 leading-snug">{{ $latestAnnouncement->judul }}</h4>
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-900/50">
                        <i class="fa-regular fa-calendar text-[10px]" aria-hidden="true"></i> Mulai: {{ $latestAnnouncement->tanggal_mulai->format('d M Y') }}
                    </span>
                    <p class="text-xs text-emerald-900/70 line-clamp-4 leading-relaxed mt-1">{{ $latestAnnouncement->isi }}</p>
                </div>
            @endif

            <div class="pt-4 mt-4 border-t border-emerald-950/8">
                <a href="{{ route('admin.pengumuman.create') }}" class="w-full min-h-10 py-2.5 bg-[#f8faf9] hover:bg-emerald-50 ring-1 ring-emerald-950/10 hover:ring-emerald-200 transition text-emerald-900 font-bold rounded-xl text-xs text-center flex items-center justify-center gap-2">
                    <i class="fa-solid fa-plus text-[10px]" aria-hidden="true"></i> Buat Pengumuman Baru
                </a>
            </div>
        </div>
    </div>

    <!-- ===== Distribusi Level (bar CSS murni) ===== -->
    <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05)] overflow-hidden">
        <div class="px-5 py-4 border-b border-emerald-950/8">
            <h3 class="font-display text-base font-bold text-emerald-950 tracking-tight">Distribusi Santri Per Jenjang Level</h3>
            <p class="text-xs text-emerald-900/50 mt-0.5">Jumlah santri aktif di setiap tingkat kelas pembelajaran.</p>
        </div>

        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-3">
            @foreach($levels as $level)
                @php
                    $w = $maxLevel > 0 ? (int) round($level->users_count / $maxLevel * 100) : 0;
                @endphp
                <div class="flex items-center gap-3">
                    <span class="w-24 shrink-0 text-xs font-bold text-emerald-900/70 truncate" title="{{ $level->nama }}">{{ $level->nama }}</span>
                    <div class="flex-1 h-2.5 rounded-full bg-emerald-950/6 overflow-hidden" role="img" aria-label="{{ $level->nama }}: {{ $level->users_count }} santri">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-700 to-emerald-500 transition-all duration-500" style="width: {{ max($w, 2) }}%"></div>
                    </div>
                    <span class="w-8 shrink-0 text-right font-display text-sm font-extrabold text-emerald-950">{{ $level->users_count }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
