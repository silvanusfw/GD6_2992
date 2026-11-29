<?php

use Illuminate\Support\Facades\Route;
use App\Models\Konser;
use App\Models\Promotor;
use App\Http\Controllers\PromotorController;
use App\Http\Controllers\KonserController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuthController;

/*
    GUIDED 9 (BLADE)
*/

// $daftarKonser = [
//     1 => ['nama' => 'Coldplay - Music of the Spheres', 'kota' => 'Jakarta', 'harga' => 1500000, 'sisa' => 25, 'tanggal' => '2027-03-15'],
//     2 => ['nama' => 'NCT Dream - The Dream Show', 'kota' => 'Jakarta', 'harga' => 1200000, 'sisa' => 0, 'tanggal' => '2027-05-20'],
//     3 => ['nama' => 'Dewa 19 - Pesta Rakyat', 'kota' => 'Yogyakarta', 'harga' => 450000, 'sisa' => 120, 'tanggal' => '2027-08-25'],
//     4 => ['nama' => 'Fourtwnty - Lelaku', 'kota' => 'Yogyakarta', 'harga' => 500000, 'sisa' => 8, 'tanggal' => '2027-10-10'],
//     5 => ['nama' => 'Sheila On 7 - Melompat Lebih Tinggi', 'kota' => 'Solo', 'harga' => 300000, 'sisa' => 50, 'tanggal' => '2027-01-28']
// ];


// Route::get('/', function () {
//     return view('home');
// })->name('home');

// Route::get('/konser', function () use ($daftarKonser) {
//     return view('konser', compact('daftarKonser'));
// })->name('konser.index');

// Route::get('/konser/{id}', function ($id) use ($daftarKonser) {
//     abort_unless(isset($daftarKonser[$id]), 404);
//     return view('konser-detail', [
//         'id' => $id,
//         'konser' => $daftarKonser[$id],
//     ]);
// })->whereNumber('id')->name('konser.detail');

// Route::view('/tentang', 'about')->name('tentang');

// //FILTER KOTA
// Route::get('konser/kota/{kota}', function($kota) use ($daftarKonser){
//     $hasil = collect($daftarKonser)->where('kota', ucfirst($kota));
//     return view('konser-detail', [
//         'kota' => $kota,
//         'konser' => $daftarKonser[$kota],
//     ]);
// })->whereAlpha('kota')->name('konser.kota');

Route::get('/', function () {
    $jumlahKonser = Konser::count();
    $jumlahPromotor = Promotor::count();
    $totalSisa = Konser::sum('sisa');

    return view('home', compact(
        'jumlahKonser',
        'jumlahPromotor',
        'totalSisa'
    ));
})->name('home');

Route::view('/tentang', 'about')->name('tentang');

Route::get('/konser', [KonserController::class, 'index'])->name('konser.index');

Route::get('/konser/create', [KonserController::class, 'create'])->name('konser.create');

Route::post('/konser', [KonserController::class, 'store'])->name('konser.store'); 

Route::get('/konser/{id}', [KonserController::class, 'show'])->whereNumber('id')->name('konser.detail');

Route::get('/konser/{id}/edit', [KonserController::class, 'edit'])->whereNumber('id')->name('konser.edit');

Route::put('/konser/{id}', [KonserController::class, 'update'])->whereNumber('id')->name('konser.update');

Route::delete('/konser/{id}', [KonserController::class, 'destroy'])->whereNumber('id')->name('konser.destroy'); //baru

//soal 1
Route::get('/promotor', [PromotorController::class, 'index'])->name('promotor.index');

Route::get('/promotor/create', [PromotorController::class, 'create'])->name('promotor.create');

Route::post('/promotor', [PromotorController::class, 'store'])->name('promotor.store');

Route::get('/promotor/{id}/edit', [PromotorController::class, 'edit'])->whereNumber('id')->name('promotor.edit');

Route::put('/promotor/{id}', [PromotorController::class, 'update'])->whereNumber('id')->name('promotor.update');

Route::delete('/promotor/{id}', [PromotorController::class, 'destroy'])->whereNumber('id')->name('promotor.destroy');

Route::get('konser/{konser}/pesan', [PesananController::class, 'create'])->whereNumber('konser')->name('pesanan.create');

Route::post('/konser/{konser}/pesan', [PesananController::class, 'store'])->whereNumber('konser')->name('pesanan.store');


Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index'); 

Route::patch('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])->whereNumber('pesanan')->name('pesanan.bayar');

Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->whereNumber('pesanan')->name('pesanan.batal'); 

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');


// Login dan logout admin  
Route::get('/login', [AuthController::class, 'showLogin']) 
    ->middleware('guest')->name('login');  

Route::post('/login', [AuthController::class, 'login']) 
    ->middleware('guest')->name('login.proses'); 

Route::post('/logout', [AuthController::class, 'logout'])  
    ->middleware('auth')->name('logout'); 

// Halaman admin: wajib login
Route::middleware('auth')->group(function () { // BARU
    // Kelola konser
    Route::get('/konser/create', [KonserController::class, 'create'])
        ->name('konser.create');
    Route::post('/konser', [KonserController::class, 'store'])
        ->name('konser.store');
    Route::get('/konser/{id}/edit', [KonserController::class, 'edit'])
        ->whereNumber('id')->name('konser.edit');
    Route::put('/konser/{id}', [KonserController::class, 'update'])
        ->whereNumber('id')->name('konser.update');
    Route::delete('/konser/{id}', [KonserController::class, 'destroy'])
        ->whereNumber('id')->name('konser.destroy');
    
        // Kelola pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');
    Route::patch('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])
        ->whereNumber('pesanan')->name('pesanan.bayar');
    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])
        ->whereNumber('pesanan')->name('pesanan.batal');
    
        // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
        ->name('laporan.pdf');
}); 