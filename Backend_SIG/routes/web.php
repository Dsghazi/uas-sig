<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Backend Laravel pada project ini hanya bertugas sebagai REST API.
| Frontend utama dijalankan dari folder Frontend_SIG (Framework7 Core).
| Halaman pemetaan Blade lama sengaja tidak diaktifkan agar tidak tertukar
| dengan aplikasi hasil revisi.
|
*/
Route::get('/', static function () {
    return response()->json([
        'application' => 'SIG Lokasi API',
        'status' => 'running',
        'message' => 'Backend aktif. Jalankan frontend Framework7 dari folder Frontend_SIG dengan npm run dev.',
        'health_endpoint' => url('/api/health'),
    ]);
});
