<?php

namespace App\Providers;

use App\Services\PrometheusMetrics;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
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
        $metrics = app(PrometheusMetrics::class);
        DB::listen(fn (QueryExecuted $query) => $metrics->observeSql($query->time / 1000));
        Route::get('/metrics', fn () => response($metrics->render(), 200, [
            'Content-Type' => 'text/plain; version=0.0.4; charset=utf-8',
        ]));
    }
}
