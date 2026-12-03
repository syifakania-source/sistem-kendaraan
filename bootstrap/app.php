<?php

use App\Http\Middleware\CekAkunAktif;
use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware role: ->middleware('role:pga')
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        // Akun yang dinonaktifkan Admin PGA otomatis dikeluarkan
        $middleware->web(append: [
            CekAkunAktif::class,
        ]);

        // Tamu yang membuka halaman terproteksi:
        // halaman karyawan -> /masuk (NIP), selain itu -> /login
        $middleware->redirectGuestsTo(
            fn (Request $request) => $request->is('karyawan/*') ? route('masuk') : route('login')
        );

        // User yang sudah login lalu membuka /login atau /masuk -> dashboard role-nya
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();

            return $user ? route($user->dashboardRoute()) : route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();