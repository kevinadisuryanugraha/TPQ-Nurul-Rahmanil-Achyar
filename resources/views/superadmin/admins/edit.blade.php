@extends('layouts.superadmin')

@section('title', 'Edit Pengurus')
@section('page_title', 'Ubah Profil Pengurus')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

    <!-- General Profile Data Form -->
    <div class="lg:col-span-2 sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Edit Profil</h3>
                <p class="sa-card-desc">Sesuaikan informasi kontak dan tingkat hak akses pengurus.</p>
            </div>
            <a href="{{ route('superadmin.admins.index') }}" class="sa-btn-ghost sa-btn-sm">
                <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali
            </a>
        </div>

        <form action="{{ route('superadmin.admins.update', $admin->id) }}" method="POST" class="p-6 space-y-6" data-confirm='{"title":"Simpan perubahan?","text":"Profil pengurus akan diperbarui sesuai data di form.","confirmText":"Ya, Simpan","icon":"question"}'>
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label for="nama" class="sa-label">Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama" id="nama" required value="{{ old('nama', $admin->nama) }}" class="sa-input">
                @error('nama')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Email -->
                <div>
                    <label for="email" class="sa-label">Alamat Email <span class="req">*</span></label>
                    <input type="email" name="email" id="email" required value="{{ old('email', $admin->email) }}" class="sa-input">
                    @error('email')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                </div>

                <!-- No. HP -->
                <div>
                    <label for="no_hp" class="sa-label">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $admin->no_hp) }}" class="sa-input">
                    @error('no_hp')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Role -->
                <div>
                    <label for="role" class="sa-label">Peran Akses <span class="req">*</span></label>
                    <select name="role" id="role" required class="sa-input">
                        <option value="admin" {{ old('role', $admin->role) === 'admin' ? 'selected' : '' }}>Admin (Pengurus/Ustadz)</option>
                        <option value="superadmin" {{ old('role', $admin->role) === 'superadmin' ? 'selected' : '' }}>Superadmin (Developer/IT)</option>
                    </select>
                    @error('role')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="is_active" class="sa-label">Status Akun <span class="req">*</span></label>
                    <select name="is_active" id="is_active" required class="sa-input"
                        {{ auth()->guard('admin')->id() == $admin->id ? 'disabled' : '' }}>
                        <option value="1" {{ old('is_active', $admin->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $admin->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @if(auth()->guard('admin')->id() == $admin->id)
                        <input type="hidden" name="is_active" value="1">
                        <p class="sa-hint text-amber-600"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Anda tidak bisa menonaktifkan akun sendiri.</p>
                    @endif
                    @error('is_active')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
                </div>
            </div>

            <div class="border-t border-[#e2e9e5] pt-6 flex items-center justify-end">
                <button type="submit" class="sa-btn-primary sa-btn-lg">
                    <i class="fa-solid fa-floppy-disk text-xs" aria-hidden="true"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Password Reset Form Card -->
    <div class="sa-card">
        <div class="sa-card-header">
            <div>
                <h3 class="sa-card-title">Reset Password</h3>
                <p class="sa-card-desc">Ubah kata sandi login pengurus ini secara paksa.</p>
            </div>
        </div>

        <form action="{{ route('superadmin.admins.reset-password', $admin->id) }}" method="POST" class="p-6 space-y-6" data-confirm='{"title":"Reset password pengurus ini?","text":"Password lama akan tidak berlaku dan diganti password baru.","confirmText":"Ya, Reset","icon":"warning"}'>
            @csrf

            <!-- New Password -->
            <div>
                <label for="password" class="sa-label">Password Baru <span class="req">*</span></label>
                <input type="password" name="password" id="password" required placeholder="Minimal 8 karakter" class="sa-input">
                @error('password')<p class="sa-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $message }}</p>@enderror
            </div>

            <div class="border-t border-[#e2e9e5] pt-6">
                <button type="submit" class="w-full h-11 px-6 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold shadow-md transition active:scale-[0.98] text-sm">
                    <i class="fa-solid fa-key text-xs" aria-hidden="true"></i> Reset Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
