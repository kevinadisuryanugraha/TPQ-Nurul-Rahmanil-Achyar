@extends('layouts.superadmin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="space-y-6">

    <!-- ===== Stat Widgets ===== -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Pengurus Aktif -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05),0_8px_24px_-12px_rgba(2,44,34,0.12)] p-5 hover:shadow-[0_2px_6px_rgba(2,44,34,0.08),0_12px_28px_-12px_rgba(2,44,34,0.18)] hover:-translate-y-0.5 transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <span class="text-xs font-bold text-emerald-900/60 uppercase tracking-wider">Pengurus Aktif</span>
                <span class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-base" aria-hidden="true"><i class="fa-solid fa-user-tie"></i></span>
            </div>
            <span class="mt-3 block font-display text-4xl font-extrabold text-emerald-950 tracking-tight leading-none">{{ $adminCount }}</span>
            <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                <i class="fa-solid fa-circle-check text-[10px]" aria-hidden="true"></i> Hak akses penuh
            </span>
        </div>

        <!-- Santri Aktif -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05),0_8px_24px_-12px_rgba(2,44,34,0.12)] p-5 hover:shadow-[0_2px_6px_rgba(2,44,34,0.08),0_12px_28px_-12px_rgba(2,44,34,0.18)] hover:-translate-y-0.5 transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <span class="text-xs font-bold text-emerald-900/60 uppercase tracking-wider">Santri Aktif</span>
                <span class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-base" aria-hidden="true"><i class="fa-solid fa-graduation-cap"></i></span>
            </div>
            <span class="mt-3 block font-display text-4xl font-extrabold text-emerald-950 tracking-tight leading-none">{{ $studentCount }}</span>
            <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-900/60">
                <i class="fa-solid fa-chart-line text-[10px]" aria-hidden="true"></i> Total terdaftar
            </span>
        </div>

        <!-- Konten Terbit -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05),0_8px_24px_-12px_rgba(2,44,34,0.12)] p-5 hover:shadow-[0_2px_6px_rgba(2,44,34,0.08),0_12px_28px_-12px_rgba(2,44,34,0.18)] hover:-translate-y-0.5 transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <span class="text-xs font-bold text-emerald-900/60 uppercase tracking-wider">Konten Terbit</span>
                <span class="w-10 h-10 shrink-0 rounded-xl bg-[#f8faf9] ring-1 ring-emerald-950/10 text-emerald-900 flex items-center justify-center text-base" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
            </div>
            <span class="mt-3 block font-display text-4xl font-extrabold text-emerald-950 tracking-tight leading-none">{{ $contentCount }}</span>
            <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-900/60">
                <i class="fa-solid fa-eye text-[10px]" aria-hidden="true"></i> Cerita & Panduan
            </span>
        </div>
    </div>

    <!-- ===== Audit Table + Info Sistem ===== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Log Aktivitas (2/3) -->
        <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05)] overflow-hidden lg:col-span-2">
            <div class="px-5 py-4 border-b border-emerald-950/8 flex items-center justify-between gap-3">
                <h3 class="font-display text-base font-bold text-emerald-950 tracking-tight">Aktivitas Terakhir Sistem</h3>
                <span class="shrink-0 inline-flex items-center gap-1.5 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-full uppercase tracking-wider">
                    <i class="fa-solid fa-shield-halved text-[9px]" aria-hidden="true"></i> Audit Trail
                </span>
            </div>
            <div class="overflow-x-auto">
                @if($activities->isEmpty())
                    <div class="p-10 text-center">
                        <span class="w-12 h-12 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-3"><i class="fa-regular fa-folder-open" aria-hidden="true"></i></span>
                        <p class="text-sm font-semibold text-emerald-900/60">Belum ada catatan aktivitas perubahan level sistem.</p>
                    </div>
                @else
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f8faf9] border-b border-emerald-950/8 text-[10px] font-bold text-emerald-900/50 uppercase tracking-wider">
                                <th class="px-5 py-3">Tanggal & Waktu</th>
                                <th class="px-5 py-3">Pengurus</th>
                                <th class="px-5 py-3">Santri</th>
                                <th class="px-5 py-3">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-950/6 text-sm text-emerald-900/80">
                            @foreach($activities as $log)
                                <tr class="hover:bg-[#f8faf9]/60 transition">
                                    <td class="px-5 py-3.5 whitespace-nowrap text-xs font-medium text-emerald-900/50">
                                        {{ $log->created_at }}
                                    </td>
                                    <td class="px-5 py-3.5 font-bold text-emerald-950">
                                        {{ $log->admin->nama ?? 'Sistem' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        {{ $log->user->nama_lengkap ?? 'N/A' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        @if($log->tipe === 'awal')
                                            <span class="px-2.5 py-1 bg-[#f8faf9] text-emerald-900 ring-1 ring-emerald-950/10 text-xs font-bold rounded-full">Set Level Awal: {{ $log->level->nama }}</span>
                                        @elseif($log->tipe === 'naik')
                                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200 text-xs font-bold rounded-full">Naik ke: {{ $log->level->nama }}</span>
                                        @else
                                            <span class="px-2.5 py-1 bg-rose-50 text-rose-800 ring-1 ring-rose-200 text-xs font-bold rounded-full">Turun ke: {{ $log->level->nama }}</span>
                                        @endif
                                        @if($log->catatan)
                                            <span class="text-xs text-emerald-900/40 block mt-1">"{{ $log->catatan }}"</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <!-- Informasi Sistem + Quick Action (1/3) -->
        <div class="space-y-5">
            <div class="bg-white rounded-2xl ring-1 ring-emerald-950/8 shadow-[0_1px_3px_rgba(2,44,34,0.05)] p-5 self-start">
                <h3 class="font-display text-base font-bold text-emerald-950 tracking-tight pb-3 border-b border-emerald-950/8">Informasi Sistem</h3>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-3">
                    <span class="text-emerald-900/50 font-medium">Nama Aplikasi</span>
                    <span class="font-bold text-emerald-950 text-right">LMS TPQ Web App</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-emerald-900/50 font-medium">Platform</span>
                    <span class="font-bold text-emerald-950">PWA</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-emerald-900/50 font-medium">Versi Rilis</span>
                    <span class="inline-flex items-center text-xs font-bold text-amber-700 bg-amber-50 ring-1 ring-amber-200 px-2 py-0.5 rounded-full">v1.0.0 (Draft Final)</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-emerald-900/50 font-medium">Framework</span>
                    <span class="font-bold text-emerald-950">Laravel {{ app()->version() }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-emerald-900/50 font-medium">PHP Engine</span>
                    <span class="font-bold text-emerald-950">{{ PHP_VERSION }}</span>
                </div>
            </div>
        </div>

        <!-- Quick Action Card -->
        <div class="bg-gradient-to-br from-[#064e3b] to-[#022c22] p-5 rounded-2xl text-white shadow-[0_8px_24px_-12px_rgba(2,44,34,0.4)] space-y-3 relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(255,255,255,0.1),transparent)] pointer-events-none"></div>
            <h3 class="font-display text-base font-bold tracking-tight relative">Menu Pintasan</h3>
            <p class="text-xs text-emerald-100/80 relative">Gunakan pintasan di bawah untuk mengakses manajemen konfigurasi.</p>
            <div class="grid grid-cols-2 gap-3 pt-1 relative">
                <a href="{{ route('superadmin.admins.create') }}" class="px-3 min-h-10 py-2.5 bg-white/10 hover:bg-white/20 transition rounded-xl text-xs font-bold text-center flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-user-plus text-[10px]" aria-hidden="true"></i>
                    <span>+ Pengurus</span>
                </a>
                <a href="{{ route('superadmin.settings') }}" class="px-3 min-h-10 py-2.5 bg-[#d97706] hover:bg-[#b45309] transition rounded-xl text-xs font-bold text-center text-white flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-sliders text-[10px]" aria-hidden="true"></i>
                    <span>Setelan</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
