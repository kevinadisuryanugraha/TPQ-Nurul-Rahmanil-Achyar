@extends('layouts.superadmin')

@section('title', 'Kelola Pengurus')
@section('page_title', 'Daftar Pengurus TPQ')

@section('content')
<div class="space-y-6">
    <!-- Toolbar -->
    <div class="sa-toolbar">
        <p class="sa-toolbar-desc">Kelola akun ustadz/ustadzah dan administrator yang mengoperasikan sistem.</p>
        <a href="{{ route('superadmin.admins.create') }}" class="sa-btn-primary">
            <i class="fa-solid fa-user-plus text-xs" aria-hidden="true"></i>
            <span>Tambah Pengurus</span>
        </a>
    </div>

    <!-- Data Table Card (DataTables 3) -->
    <div class="sa-card overflow-hidden">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Data Pengurus</h3>
                <p class="sa-card-desc">Cari, urutkan, filter, dan ekspor daftar akun pengurus.</p>
            </div>
            <span class="sa-badge-emerald"><i class="fa-solid fa-users text-[10px]" aria-hidden="true"></i> {{ $admins->count() }} akun</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left" data-datatable>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="no-export text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 shrink-0 rounded-full bg-emerald-950/90 text-amber-300 text-[11px] font-bold flex items-center justify-center ring-1 ring-amber-400/30">{{ strtoupper(substr($admin->nama, 0, 1)) }}</span>
                                    <span class="font-bold">{{ $admin->nama }}</span>
                                </div>
                            </td>
                            <td class="font-medium text-emerald-950/70">{{ $admin->email }}</td>
                            <td class="font-medium text-emerald-950/70">{{ $admin->no_hp ?? '-' }}</td>
                            <td>
                                @if($admin->isSuperadmin())
                                    <span class="sa-badge-amber"><i class="fa-solid fa-shield-halved text-[9px]" aria-hidden="true"></i> Superadmin</span>
                                @else
                                    <span class="sa-badge-emerald"><i class="fa-solid fa-user-gear text-[9px]" aria-hidden="true"></i> Admin</span>
                                @endif
                            </td>
                            <td>
                                @if($admin->is_active)
                                    <span class="sa-badge-emerald"><span class="sa-badge-dot bg-emerald-500"></span> Aktif</span>
                                @else
                                    <span class="sa-badge-rose"><span class="sa-badge-dot bg-rose-500"></span> Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-emerald-950/45 text-xs">{{ $admin->created_at->format('d M Y') }}</td>
                            <td class="text-right no-export whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('superadmin.admins.edit', $admin->id) }}" class="inline-flex w-8 h-8 items-center justify-center rounded-lg text-emerald-950/55 hover:text-emerald-800 hover:bg-emerald-50 transition" title="Edit Profil & Reset Password">
                                    <i class="fa-solid fa-pen-to-square text-[13px]" aria-hidden="true"></i>
                                </a>
                                @if(auth()->guard('admin')->id() !== $admin->id && $admin->is_active)
                                    <form action="{{ route('superadmin.admins.destroy', $admin->id) }}" method="POST" class="inline"
                                          data-confirm="{{ json_encode(['title' => 'Nonaktifkan akun ini?', 'text' => 'Akun '.$admin->nama.' tidak akan bisa login lagi. Dapat dipulihkan lewat edit profil.', 'confirmText' => 'Ya, Nonaktifkan', 'icon' => 'warning'], JSON_HEX_TAG) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex w-8 h-8 items-center justify-center rounded-lg text-rose-600 hover:text-rose-800 hover:bg-rose-50 transition" title="Nonaktifkan Pengurus">
                                            <i class="fa-solid fa-user-slash text-[13px]" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="py-12 text-center text-emerald-950/35">
                                    <i class="fa-regular fa-user text-4xl mb-3 block"></i>
                                    <p class="text-sm">Belum ada data pengurus terdaftar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
