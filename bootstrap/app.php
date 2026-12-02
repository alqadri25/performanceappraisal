<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->web(append: [
            \App\Http\Middleware\RestoreServerlessSession::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'logout',
            'logout/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->is('logout') || $request->is('logout/*')) {
                return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem.');
            }
            if (\Illuminate\Support\Facades\Auth::check()) {
                return redirect()->back()->withInput()->with('error', 'Token halaman kedaluwarsa, silakan kirim ulang.');
            }
            return redirect()->route('login')->with('info', 'Sesi Anda telah kedaluwarsa. Silakan masuk kembali.');
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['error' => true, 'message' => 'Sesi Anda telah berakhir. Silakan login kembali.'], 401);
            }
            return redirect()->guest(route('login'));
        });

        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Data yang dimasukkan tidak valid.',
                    'errors' => $e->errors(),
                ], 422);
            }
            return null;
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['error' => true, 'message' => 'Data tidak ditemukan.'], 404);
            }
            return response()->view('errors.refresh', [
                'title' => 'DATA TIDAK DITEMUKAN',
                'message' => 'Halaman atau data yang Anda cari tidak tersedia atau telah dipindahkan.',
            ], 404);
        });

        $exceptions->render(function (HttpException $e, Request $request) {
            $status = $e->getStatusCode();
            if ($status === 419) {
                if ($request->is('logout') || $request->is('logout/*')) {
                    return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem.');
                }
                if (\Illuminate\Support\Facades\Auth::check()) {
                    return redirect()->back()->withInput()->with('error', 'Token halaman kedaluwarsa, silakan kirim ulang.');
                }
                return redirect()->route('login')->with('info', 'Sesi Anda telah kedaluwarsa. Silakan masuk kembali.');
            }
            if ($status === 403) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => true, 'message' => 'Akses ditolak. Anda tidak memiliki kewenangan untuk halaman ini.'], 403);
                }
                return response()->view('errors.refresh', [
                    'title' => 'AKSES DITOLAK',
                    'message' => 'Anda tidak memiliki hak akses untuk membuka halaman atau melakukan tindakan ini.',
                ], 403);
            }
            if (in_array($status, [500, 502, 503, 504], true)) {
                Log::error('HTTP ' . $status . ' on ' . $request->fullUrl() . ': ' . $e->getMessage());
                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => true,
                        'title' => 'TOLONG LAKUKAN REFRESH ULANG',
                        'message' => 'Terjadi gangguan sementara pada server. Silakan tekan tombol Refresh Ulang.',
                    ], $status);
                }
                return response()->view('errors.refresh', [
                    'title' => 'TOLONG LAKUKAN REFRESH ULANG',
                    'message' => 'Terjadi gangguan sementara pada server atau jaringan. Silakan tekan tombol Refresh Ulang untuk melanjutkan.',
                ], $status);
            }
        });

        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($e instanceof HttpException || $e instanceof ValidationException || $e instanceof AuthenticationException || $e instanceof TokenMismatchException) {
                return null;
            }
            Log::error('Unhandled server error on ' . $request->fullUrl() . ' [' . get_class($e) . ']: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => true,
                    'title' => 'TOLONG LAKUKAN REFRESH ULANG',
                    'message' => 'Terjadi gangguan sementara pada server. Silakan tekan tombol Refresh Ulang.',
                ], 500);
            }
            return response()->view('errors.refresh', [
                'title' => 'TOLONG LAKUKAN REFRESH ULANG',
                'message' => 'Terjadi gangguan sementara saat memproses data. Silakan tekan tombol Refresh Ulang untuk melanjutkan.',
            ], 500);
        });
    })->create();