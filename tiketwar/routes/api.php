<?php

use App\Http\Controllers\Api\PesananController; 
use App\Http\Controllers\Api\KonserController; 
use App\Http\Controllers\Api\TokenController;
use App\Http\Controllers\Api\LaporanController as ApiLaporanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ping', function () {
    return response()->json(['pesan' => 'API TiketWar aktif']);
});

Route::post('/konser/{konser}/pesanan', [PesananController::class, 'store']) // BARU
    ->whereNumber('konser')->name('api.pesanan.store'); 


// Token admin (Tugas Rumah: Sanctum dan Audit Keamanan)
Route::post('/login', [TokenController::class, 'store'])
    ->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [TokenController::class, 'destroy'])
        ->name('api.logout');

    Route::get('/admin/pesanan', [PesananController::class, 'index'])
        ->middleware('abilities:pesanan:baca')
        ->name('api.admin.pesanan.index');

    Route::post('/konser', [KonserController::class, 'store'])
    ->name('api.konser.store');

    Route::put('/konser/{konser}', [KonserController::class, 'update'])
        ->name('api.konser.update');

    Route::delete('/konser/{konser}', [KonserController::class, 'destroy'])
        ->name('api.konser.destroy');

    Route::get('/admin/laporan', [ApiLaporanController::class, 'index'])
        ->name('api.admin.laporan.index');
});

Route::post('/login', [TokenController::class, 'store'])
    ->middleware('throttle:login')->name('api.login');