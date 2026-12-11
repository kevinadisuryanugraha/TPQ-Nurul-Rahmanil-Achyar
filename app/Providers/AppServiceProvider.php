<?php

namespace App\Providers;

use App\Models\LandingSetting;
use App\Support\AdminPanel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public const SETTINGS_CACHE_KEY = 'app_settings_json';

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        view()->composer('*', function ($view) {
            // Tangkap switch panel (?panel=pengurus|superadmin). Harus jalan saat
            // session sudah di-start oleh middleware (bukan di boot provider).
            AdminPanel::handleSwitchRequest();

            $settings = Cache::rememberForever(self::SETTINGS_CACHE_KEY, function () {
                $defaults = [
                    'nama_tpq' => 'TPQ Al-Istiqomah',
                    'logo_tpq' => '/images/logo-default.png',
                    'deskripsi_tpq' => 'Taman Pendidikan Al-Qur\'an Al-Istiqomah',
                    'tahun_ajaran' => '2025/2026',
                    'sesi' => ['Pagi', 'Sore', 'Malam'],
                    'alamat_tpq' => '',
                    'telepon_tpq' => '',
                    'nama_kepala_tpq' => '',
                ];

                if (Storage::exists('settings.json')) {
                    try {
                        return json_decode(Storage::get('settings.json'), true) ?: $defaults;
                    } catch (\Exception $e) {
                        return $defaults;
                    }
                }

                return $defaults;
            });

            $view->with('appSettings', $settings);
        });

        view()->composer(['layouts.public', 'public.*', 'auth.login'], function ($view) {
            $landingAll = [];
            try {
                if (Schema::hasTable('landing_settings')) {
                    $landingAll = LandingSetting::getAllCached();
                }
            } catch (\Throwable $e) {
                $landingAll = [];
            }

            $view->with('sharedLanding', $landingAll);
        });
    }
}
