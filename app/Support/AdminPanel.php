<?php

namespace App\Support;

/**
 * Menentukan shell layout untuk halaman yang dipakai bersama admin & superadmin
 * (CMS Landing Page). Superadmin memilih panel aktif secara eksplisit lewat
 * tombol "Panel Superadmin" / "Masuk Panel Pengurus" (query param ?panel=...),
 * flag disimpan di session supaya shell konsisten selama berpindah halaman.
 */
class AdminPanel
{
    public const SESSION_KEY = 'panel_mode';

    /** Mode panel aktif: 'superadmin' (default) atau 'pengurus' (jika superadmin memilih masuk panel pengurus). */
    public static function mode(): string
    {
        $user = auth()->guard('admin')->user();

        if (! $user?->isSuperadmin()) {
            return 'pengurus';
        }

        return session(self::SESSION_KEY) === 'pengurus' ? 'pengurus' : 'superadmin';
    }

    /** Layout shell yang dipakai view bersama (CMS Landing). */
    public static function layout(): string
    {
        return self::mode() === 'pengurus' ? 'layouts.admin' : 'layouts.superadmin';
    }

    /** Tangkap query param ?panel= dari tombol switch antar panel. */
    public static function handleSwitchRequest(): void
    {
        $panel = request()->query('panel');

        if (! in_array($panel, ['pengurus', 'superadmin'], true)) {
            return;
        }

        $user = auth()->guard('admin')->user();

        if ($user?->isSuperadmin()) {
            session([self::SESSION_KEY => $panel]);
        }
    }
}
