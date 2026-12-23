<?php

use App\Http\Middleware\CekLevel;
use App\Http\Middleware\CekMaintenance;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'maintenance.cek' => CekMaintenance::class,
            'level' => CekLevel::class,
        ]);

        // CI3 menyimpan isian kosong sebagai string kosong, dan kolom lama banyak yang NOT NULL,
        // jadi string kosong tidak diubah menjadi null.
        $middleware->remove(ConvertEmptyStringsToNull::class);
        $middleware->trimStrings(except: ['pass1', 'pass2', 'pass3']);

        // Pengganti cek $this->session->userdata('authenticated') di constructor controller CI3
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('home'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
