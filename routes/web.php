<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterMitraController;
use App\Http\Controllers\Auth\RegisterUserController;
use App\Http\Controllers\CostumerController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('LandingPage');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::get('/register/mitra', [RegisterMitraController::class, 'index'])->name('register.mitra');
Route::post('/register/mitra', [RegisterMitraController::class, 'register'])->name('register.mitra.post');

Route::get('/register/user', [RegisterUserController::class, 'index'])->name('register.user');
Route::post('/register/user', [RegisterUserController::class, 'register'])->name('register.user.post');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    // Page Approval Mitra
    Route::get('/admin/approval-mitra', [AdminController::class, 'ApprovalMitra'])->name('admin.approvalMitra');
    Route::post('/admin/approve-mitra/{id}', [AdminController::class, 'approveMitra'])->name('admin.approveMitra');
    Route::get('/admin/approval-mitra/search', [AdminController::class, 'SearchMitra'])->name('admin.searchDataMitra');
    Route::post('/admin/reject-mitra/{id}', [AdminController::class, 'rejectMitra'])->name('admin.rejectMitra');
    Route::get('/admin/detail-mitra/{id}', [AdminController::class, 'DetailMitra'])->name('admin.detailMitra');
    
    // Page Data Pelanggan
    Route::get('/admin/data-pelanggan', [AdminController::class, 'DataPelanggan'])->name('admin.dataPelanggan');
    Route::get('/admin/data-pelanggan/status', [AdminController::class, 'filterData'])->name('admin.filterData');
    Route::get('/admin/data-pelanggan/search', [AdminController::class, 'searchDataPelanggan'])->name('admin.searchDataPelanggan');
    Route::get('/admin/data-pelanggan/detail-pelanggan/{id}', [AdminController::class, 'detailDataPelanggan'])->name('admin.detailDataPelanggan');
    Route::post('/admin/data-pelanggan/blokir/{id}', [AdminController::class, 'blokirAkunPelanggan'])->name('admin.blokirAkun');
    Route::post('/admin/data-pelanggan/pulihkan/{id}', [AdminController::class, 'pulihkanAkunPelanggan'])->name('admin.pulihkanAkun');
    Route::delete('/admin/data-pelanggan/hapus/{id}', [AdminController::class, 'hapusAkunPelanggan'])->name('admin.hapusAkun');
    
    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
});

Route::middleware(['auth', 'role:costumer'])->group(function () {
    Route::get('/costumer/dashboard', [CostumerController::class, 'index'])->name('costumer.dashboard');
    Route::post('/costumer/logout', [CostumerController::class, 'logout'])->name('costumer.logout');

});
    
Route::middleware(['auth', 'role:mitra', 'mitra.approved'])->group(function () {
    Route::get('/mitra/dashboard', [MitraController::class, 'index'])->name('mitra.dashboard');
    Route::post('/mitra/logout', [MitraController::class, 'logout'])->name('mitra.logout');

});