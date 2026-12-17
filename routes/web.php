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
    Route::patch('/admin/data-mitra/{id}/langganan', [AdminController::class, 'updateLanggananMitra'])->name('admin.updateLanggananMitra');
    Route::get('/admin/approval-mitra/detail/{id}', [AdminController::class, 'DetailApprovalMitra'])->name('admin.detailApprovalMitra');
    Route::post('/admin/approve-mitra/{id}', [AdminController::class, 'approveMitra'])->name('admin.approveMitra');
    Route::get('/admin/approval-mitra/search', [AdminController::class, 'SearchMitra'])->name('admin.searchMitra');
    Route::post('/admin/reject-mitra/{id}', [AdminController::class, 'rejectMitra'])->name('admin.rejectMitra');
    
    // Page Data Pelanggan
    Route::get('/admin/data-pelanggan', [AdminController::class, 'DataPelanggan'])->name('admin.dataPelanggan');
    Route::get('/admin/data-pelanggan/status', [AdminController::class, 'filterData'])->name('admin.filterData');
    Route::get('/admin/data-pelanggan/search', [AdminController::class, 'searchDataPelanggan'])->name('admin.searchDataPelanggan');
    Route::get('/admin/data-pelanggan/detail-pelanggan/{id}', [AdminController::class, 'detailDataPelanggan'])->name('admin.detailDataPelanggan');
    Route::post('/admin/data-pelanggan/blokir/{id}', [AdminController::class, 'blokirAkunPelanggan'])->name('admin.blokirAkun');
    Route::post('/admin/data-pelanggan/pulihkan/{id}', [AdminController::class, 'pulihkanAkunPelanggan'])->name('admin.pulihkanAkun');
    Route::delete('/admin/data-pelanggan/hapus/{id}', [AdminController::class, 'hapusAkunPelanggan'])->name('admin.hapusAkun');
    
    // page Data Mitra
    Route::get('/admin/data-mitra', [AdminController::class, 'dataMitra'])->name('admin.dataMitra');
    Route::get('/admin/data-mitra/search', [AdminController::class, 'searchDataMitra'])->name('admin.searchDataMitra');
    Route::get('/admin/data-mitra/status', [AdminController::class, 'filterDataMitra'])->name('admin.filterDataMitra');
    Route::post('/admin/data-mitra/blokir/{id}', [AdminController::class, 'blokirAkunMitra'])->name('admin.blokirAkunMitra');
    Route::post('/admin/data-mitra/pulihkan/{id}', [AdminController::class, 'pulihkanAkunMitra'])->name('admin.pulihkanAkunMitra');
    Route::delete('/admin/data-mitra/hapus/{id}', [AdminController::class, 'hapusAkunMitra'])->name('admin.hapusAkunMitra');
    Route::get('/admin/data-mitra/detail-mitra/{id}', [AdminController::class, 'DetailDataMitra'])->name('admin.detailDataMitra');

    // Page Data Layanan Jasa
    Route::get('/admin/data-layanan-jasa/', [AdminController::class, 'approvalLayananJasa'])->name('admin.approvalLayananJasa');
    Route::get('/admin/data-layanan-jasa/search', [AdminController::class, 'searchApprovalLayananJasa'])->name('admin.searchApprovalLayananJasa');
    Route::get('/admin/data-layanan-jasa/detail/{id}', [AdminController::class, 'detailApprovalLayananJasa'])->name('admin.detailApprovalLayananJasa');
    Route::post('/admin/data-layanan-jasa/approve/{id}', [AdminController::class, 'approveLayananJasa'])->name('admin.approveLayananJasa');
    Route::post('/admin/data-layanan-jasa/reject/{id}', [AdminController::class, 'rejectLayananJasa'])->name('admin.rejectLayananJasa');

    // Page Kategori Mitra
    Route::get('/admin/data-mitra/Kategori', [AdminController::class, 'kategoriMitra'])->name('admin.kategoriMitra');
    Route::get('/admin/data-mitra/Kategori/search', [AdminController::class, 'searchKategoriMitra'])->name('admin.searchKategoriMitra');
    Route::get('/admin/data-mitra/tambah-Kategori', [AdminController::class, 'tambahKategoriView'])->name('admin.tambahKategoriView');
    Route::post('/admin/data-mitra/tambah-Kategori', [AdminController::class, 'tambahKategori'])->name('admin.tambahKategori');
    Route::get('/admin/data-mitra/edit-Kategori/{id}', [AdminController::class, 'editKategoriView'])->name('admin.editKategori');
    Route::put('/admin/data-mitra/edit-Kategori/{id}', [AdminController::class, 'updateKategori'])->name('admin.updateKategori');
    Route::delete('/admin/data-mitra/hapus-Kategori/{id}', [AdminController::class, 'hapusKategori'])->name('admin.hapusKategori');

    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    });
    
    Route::middleware(['auth', 'role:costumer'])->group(function () {
        Route::get('/costumer/dashboard', [CostumerController::class, 'index'])->name('costumer.dashboard');
        Route::get('/costumer/dashboard/search', [CostumerController::class, 'searchLayananJasa'])->name('costumer.searchLayananJasa');
        
        Route::get('/costumer/pesanan/{id}', [CostumerController::class, 'pesanan'])->name('costumer.pesanan');
        Route::post('/costumer/pesanan/store', [CostumerController::class, 'pesananStore'])->name('costumer.pesananStore');
        
        Route::get('/costumer/pesanan-saya', [CostumerController::class, 'pesananSaya'])->name('costumer.pesananSaya');
        Route::get('/costumer/pesanan-saya/search', [CostumerController::class, 'searchPesananSaya'])->name('costumer.searchPesananSaya');
        Route::get('/costumer/pesanan-saya/filter', [CostumerController::class, 'filterPesananSaya'])->name('costumer.filterPesananSaya');
        Route::post('/costumer/pesanan/{id}/dibatalkan', [CostumerController::class, 'batalkanPesanan'])->name('costumer.batalkanPesanan');
        
        Route::get('/costumer/profile', [CostumerController::class, 'profile'])->name('costumer.profile');
        Route::get('/costumer/editProfile/{id}', [CostumerController::class, 'editProfile'])->name('costumer.editProfile');
        Route::put('/costumer/updateProfile/{id}', [CostumerController::class, 'updateProfile'])->name('costumer.updateProfile');
       
        Route::post('/costumer/logout', [CostumerController::class, 'logout'])->name('costumer.logout');
        
        });
        
    Route::middleware(['auth', 'role:mitra', 'mitra.approved'])->group(function () {
        Route::get('/mitra/dashboard', [MitraController::class, 'index'])->name('mitra.dashboard');

        Route::get('/mitra/katalog-jasa', [MitraController::class, 'katalogJasa'])->name('mitra.katalogJasaMitra');
        Route::get('/mitra/katalog-jasa/search', [MitraController::class, 'SearchKatalogJasa'])->name('mitra.searchKatalogJasa');
        Route::get('/mitra/tambah-katalog-jasa', [MitraController::class, 'TambahKatalogJasaView'])->name('mitra.tambahKatalogJasaView');
        Route::get('/mitra/edit-katalog-jasa/{id}', [MitraController::class, 'EditKatalogJasaView'])->name('mitra.editKatalogJasaView');
        Route::put('/mitra/edit-katalog-jasa/{id}', [MitraController::class, 'EditKatalogJasa'])->name('mitra.editKatalogJasa');
        Route::post('/mitra/tambah-katalog-jasa/post', [MitraController::class, 'TambahKatalogJasa'])->name('mitra.tambahKatalogJasa');
        Route::delete('/mitra/katalog-jasa/hapus/{id}', [MitraController::class, 'HapusKatalogJasa'])->name('mitra.hapusKatalogJasa');
        
        Route::get('/mitra/pesanan-masuk', [MitraController::class, 'pesananMasuk'])->name('mitra.pesananMasuk');
        Route::get('/mitra/pesanan-masuk/search', [MitraController::class, 'searchPesananMasuk'])->name('mitra.searchPesananMasuk');
        Route::get('/mitra/pesanan-masuk/filter', [MitraController::class, 'filterPesananMasuk'])->name('mitra.filterPesananMasuk');
        Route::post('mitra/pesanan-masuk/{id}/tolak', [MitraController::class, 'tolakPesanan'])->name('mitra.tolakPesanan');
        Route::delete('mitra/pesanan-masuk/{id}/hapus', [MitraController::class, 'hapusPesanan'])->name('mitra.hapusPesanan');
        Route::post('mitra/pesanan-masuk/{id}/terima', [MitraController::class, 'terimaPesanan'])->name('mitra.terimaPesanan');
        Route::post('mitra/pesanan-masuk/{id}/proses', [MitraController::class, 'kerjakanPesanan'])->name('mitra.kerjakanPesanan');
        Route::post('/mitra/pesanan-masuk/{id}/selesaikan', [MitraController::class, 'selesaikanPesanan'])->name('mitra.selesaikanPesanan');

        Route::get('/mitra/profile-mitra', [MitraController::class, 'profileMitraJasaView'])->name('mitra.profileMitraJasa');
        Route::get('/mitra/profile-mitra-edit/{id}', [MitraController::class, 'EditProfileMitraJasaView'])->name('mitra.editProfileMitraJasa');
        Route::put('/mitra/profile-mitra-update/{id}', [MitraController::class, 'updateProfileMitraJasa'])->name('mitra.updateProfileMitraJasa');
        
        Route::get('/mitra/paketLangganan', [MitraController::class, 'paketLangganan'])->name('mitra.paketLangganan');

        Route::post('/mitra/logout', [MitraController::class, 'logout'])->name('mitra.logout');

});