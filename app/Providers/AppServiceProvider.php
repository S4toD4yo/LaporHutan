<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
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
        // Batas kirim laporan per akun (OWASP API4:2023 Unrestricted Resource Consumption):
        // mencegah satu akun membanjiri database & disk dengan laporan palsu.
        // Key menit dan harian sengaja dibedakan; kalau sama, keduanya berbagi satu penghitung.
        RateLimiter::for('kirim-laporan', function (Request $request) {
            $id = $request->user()->id;
            $tolak = fn () => back()->withErrors([
                'limit' => 'Kamu sudah mengirim terlalu banyak laporan. Coba lagi nanti.',
            ]);

            return [
                Limit::perMinute(5)->by('menit:'.$id)->response($tolak),
                Limit::perDay(20)->by('hari:'.$id)->response($tolak),
            ];
        });
    }
}
