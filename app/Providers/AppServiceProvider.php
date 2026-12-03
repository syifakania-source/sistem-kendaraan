<?php

namespace App\Providers;

use App\Models\Peminjaman;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['pga.*', 'layouts.*'], function ($view) {
            static $antrean = null;
            $antrean ??= Peminjaman::menunggu()->count();

            $view->with('antreanMenunggu', $antrean);
        });
    }
}