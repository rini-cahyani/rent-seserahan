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
        // Rate limiter `cek-booking` membatasi 5 percobaan per menit per IP.
        RateLimiter::for('cek-booking', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    $pesan = 'Terlalu banyak percobaan pengecekan booking. Silakan coba lagi dalam 1 menit.';

                    if ($request->expectsJson()) {
                        return response()->json([
                            'message' => $pesan,
                        ], 429, $headers);
                    }

                    return back()
                        ->withInput($request->only('kode_booking'))
                        ->withErrors(['cek_booking' => $pesan]);
                });
        });
    }
}
