<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminKegiatanController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;
use App\Models\Kegiatan;
use App\Models\User;

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'actionLogin'])->name('login.action');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/tentang', 'tentang.index')->name('tentang');

Route::view('/pelayanan', 'pelayanan.index')->name('pelayanan');

Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');

Route::get('/kegiatan/{kegiatan:slug}', [KegiatanController::class, 'show'])->name('kegiatan.show');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        $totalKegiatan = Kegiatan::count();
        $totalUsers = User::count();
        $kegiatanBulanIni = Kegiatan::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();
        $kegiatanTerbaru = Kegiatan::latest()->take(5)->get();

        return view('admin.home', compact(
            'totalKegiatan',
            'totalUsers',
            'kegiatanBulanIni',
            'kegiatanTerbaru'
        ));
    })->name('home');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::get('kegiatan/pdf', [AdminKegiatanController::class, 'exportPdf'])->name('kegiatan.pdf');

    Route::resource('kegiatan', AdminKegiatanController::class);
});
