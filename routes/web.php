<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Seller\DashboardController;
// use App\Http\Controllers\TrackingPacketController;
use App\Http\Controllers\User\DetailProdukController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\DaftarPesananController;
use App\Http\Controllers\Seller\DaftarProdukController;
use App\Http\Controllers\Seller\EditProdukController;
use App\Http\Controllers\Seller\ProdukController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\KeranjangController;
use App\Http\Controllers\User\MetodePembayaranController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\PesananController;
use App\Http\Controllers\User\ProfileUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PusatBantuanController;
use App\Http\Controllers\AkomodasiController;
use App\Http\Controllers\Admin\AdminAkomodasiController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\SuperAdmin\AuthController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\SellerController;
use App\Http\Controllers\SuperAdmin\TransactionController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BayarController;
use App\Http\Controllers\ChatBantuanController;
use App\Http\Controllers\Admin\AdminPembayaranController;
use App\Http\Controllers\MidtransController;
use Barryvdh\DomPDF\Facade\Pdf;

Route::post('/user/midtrans/process', [PaymentController::class, 'midtransProcess'])->name('user.midtrans.process');
Route::post('/user/midtrans/callback', [PaymentController::class, 'midtransCallback']);
Route::get('/user/midtrans/success', [PaymentController::class, 'midtransSuccess'])->name('user.midtrans.success');
Route::get('/user/midtrans/failure', [PaymentController::class, 'midtransFailure'])->name('user.midtrans.failure');

Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('user.processPayment');

Route::get('/product/location/{id}', [App\Http\Controllers\User\PesananController::class, 'showLocation'])->name('user.product.location');

Route::get('/bayar/{id}', [BayarController::class, 'form'])->name('bayar.form');
Route::post('/bayar/{id}', [BayarController::class, 'proses'])->name('bayar.proses');
Route::get('/pembayaran/sukses', [BayarController::class, 'sukses'])->name('pembayaran.sukses');
Route::get('/pembayaran/pending', [BayarController::class, 'pending'])->name('pembayaran.pending');
Route::get('/pembayaran/gagal', [BayarController::class, 'gagal'])->name('pembayaran.gagal');

// Dashboard routes for different roles
Route::middleware(['auth', 'role.check'])->prefix('dashboardd')->name('dashboardd.')->group(function () {
    // Main dashboard route
    Route::get('/', 'App\Http\Controllers\DashboardController@index')->name('index');

    // Laporan management routes
    Route::get('/laporan', 'App\Http\Controllers\DashboardController@laporan')->name('laporan');
    Route::get('/laporan/{id}', 'App\Http\Controllers\DashboardController@showLaporan')->name('laporan.show');
    Route::post('/laporan/{id}/update-status', 'App\Http\Controllers\DashboardController@updateStatus')->name('laporan.update-status');
    Route::get('/export/excel', [DashboardController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/pdf', [DashboardController::class, 'exportPdf'])->name('export.pdf');
});

// Admin Jasa Routes (for akomodasi verification)
Route::middleware(['auth', 'role.check'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard dengan statistik akomodasi
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminJasaController::class, 'dashboard'])->name('dashboard');

    // Verifikasi Akomodasi routes
    Route::get('/jasa/verifikasi', [App\Http\Controllers\Admin\AdminJasaController::class, 'verifikasiJasa'])->name('jasa.verifikasi');
    Route::get('/jasa/{id}', [App\Http\Controllers\Admin\AdminJasaController::class, 'showJasa'])->name('jasa.show');
    Route::post('/jasa/{id}/approve', [App\Http\Controllers\Admin\AdminJasaController::class, 'approveJasa'])->name('jasa.approve');
    Route::post('/jasa/{id}/reject', [App\Http\Controllers\Admin\AdminJasaController::class, 'rejectJasa'])->name('jasa.reject');
    Route::post('/jasa/bulk-action', [App\Http\Controllers\Admin\AdminJasaController::class, 'bulkAction'])->name('jasa.bulk-action');

    // API routes for statistics
    Route::get('/api/jasa/statistics', [App\Http\Controllers\Admin\AdminJasaController::class, 'getStatistics'])->name('jasa.statistics');
});


Route::get('/bantuan', [PusatBantuanController::class, 'index'])->name('bantuan.index');


// Super Admin Routes
Route::prefix('super-admin')->name('super_admin.')->group(function () {
    // Authentication Routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Routes
    Route::middleware('auth:super_admin')->group(function () {
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // User Management Routes
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

        // Seller Management Routes
        Route::get('/sellers', [SellerController::class, 'index'])->name('sellers.index');
        Route::get('/sellers/{seller}', [SellerController::class, 'show'])->name('sellers.show');

        // Transaction Management Routes
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    });
});



Route::post('/profile/location/update', [App\Http\Controllers\LocationController::class, 'update'])->name('user.location.update');
// Add this to your routes/web.php file
Route::get('/edit-toko', [App\Http\Controllers\TokoController::class, 'edit'])->name('edit.toko');
Route::post('/update-toko', [App\Http\Controllers\TokoController::class, 'update'])->name('update.toko');

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/akomodasi', [AdminAkomodasiController::class, 'index'])->name('admin.akomodasi.index');
    Route::get('/akomodasi/create', [AdminAkomodasiController::class, 'create'])->name('admin.akomodasi.create');
    Route::post('/akomodasi', [AdminAkomodasiController::class, 'store'])->name('admin.akomodasi.store');
    Route::get('/akomodasi/{id}/edit', [AdminAkomodasiController::class, 'edit'])->name('admin.akomodasi.edit');
    Route::put('/akomodasi/{id}', [AdminAkomodasiController::class, 'update'])->name('admin.akomodasi.update');
    Route::delete('/akomodasi/{id}', [AdminAkomodasiController::class, 'destroy'])->name('admin.akomodasi.destroy');

    // Akomodasi submissions approval routes
    Route::post('/akomodasi-submissions/{id}/approve', [App\Http\Controllers\Admin\AkomodasiSubmissionController::class, 'approve'])->name('admin.akomodasi-submissions.approve');
    Route::post('/akomodasi-submissions/{id}/reject', [App\Http\Controllers\Admin\AkomodasiSubmissionController::class, 'reject'])->name('admin.akomodasi-submissions.reject');

    Route::get('/pembayaran/{akomodasi}', [App\Http\Controllers\Admin\AdminPembayaranController::class, 'index'])->name('admin.pembayaran.index');
    Route::post('/pembayaran/{pembayaran}/update', [App\Http\Controllers\Admin\AdminPembayaranController::class, 'update'])->name('admin.pembayaran.update');
});

// Dashboard routes for different roles
Route::middleware(['auth', 'role.check'])->prefix('dashboard')->name('dashboard.')->group(function () {
    // Main dashboard route
    Route::get('/', 'App\Http\Controllers\DashboardController@index')->name('index');

    // Laporan management routes
    Route::get('/laporan', 'App\Http\Controllers\DashboardController@laporan')->name('laporan');
    Route::get('/laporan/{id}', 'App\Http\Controllers\DashboardController@showLaporan')->name('laporan.show');
    Route::post('/laporan/{id}/update-status', 'App\Http\Controllers\DashboardController@updateStatus')->name('laporan.update-status');
    Route::get('/laporan/export/excel', 'App\Http\Controllers\DashboardController@exportExcel')->name('laporan.export.excel');
    Route::get('/laporan/export/pdf', 'App\Http\Controllers\DashboardController@exportPdf')->name('laporan.export.pdf');
});
Route::get('/', function () {
    return view('landingpage');
})->name('landingpage');
Route::get('/home', [HomeController::class, 'index']);
// Rute untuk register seller (hanya untuk guest)
Route::get('/register-seller', [RegisteredUserController::class, 'createSeller'])->name('register.seller');
Route::post('/register-store', [RegisteredUserController::class, 'storeSeller'])->name('register.seller.store');

// Rute untuk login dan register (hanya untuk guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware(['auth', 'role:seller'])->group(function () {
    // Bagian Seller
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('seller.dashboard');

    Route::get('/tambah-produk', [ProdukController::class, 'create'])->name('seller.tambahProduk');
    Route::post('/store-produk', [ProdukController::class, 'store'])->name('seller.storeProduk');

    Route::get('/daftar-produk', [DaftarProdukController::class, 'index'])->name('seller.daftarProduk');
    Route::get('/edit-produk/{id}', [EditProdukController::class, 'edit'])->name('seller.editProduk');
    Route::put('/update-produk/{id}', [EditProdukController::class, 'update'])->name('seller.updateProduk');
    Route::delete('/delete-produk/{id}', [EditProdukController::class, 'destroy'])->name('seller.deleteProduk');

    Route::get('/seller/daftar-pesanan', [DaftarPesananController::class, 'index'])->name('seller.daftarPesanan');
    Route::post('/update-status/{id}', [DaftarPesananController::class, 'updateStatus'])->name('update.status.pesanan');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    // Bagian User

    Route::prefix('laporan')->name('laporan.')->group(function () {
        // Pilih tujuan laporan
        Route::get('/pilih', [LaporanController::class, 'pilih'])->name('pilih');

        // Form pembuatan laporan
        Route::get('/create', [LaporanController::class, 'create'])->name('create');

        // Simpan laporan baru
        Route::post('/store', [LaporanController::class, 'store'])->name('store');

        // Halaman sukses setelah submit laporan
        Route::get('/success/{id}', [LaporanController::class, 'success'])->name('success');

        // Cek status laporan berdasarkan kode
        Route::get('/cek-status', [LaporanController::class, 'cekStatus'])->name('cek-status');
        Route::post('/cek-status', [LaporanController::class, 'cekStatus']);

        // Daftar laporan berdasarkan no HP - FORM PENCARIAN
        Route::get('/daftar', [LaporanController::class, 'daftarLaporanForm'])->name('daftar-form');
        // Hasil pencarian daftar laporan
        Route::post('/daftar', [LaporanController::class, 'daftarLaporan'])->name('daftar');
        Route::get('/daftar/hasil', [LaporanController::class, 'daftarLaporan'])->name('daftar.hasil');

        // Detail laporan - HARUS BERADA DI PALING BAWAH
        Route::get('/{id}', [LaporanController::class, 'show'])->name('show')->where('id', '[0-9]+');
    });


    // Rute untuk Pusat Bantuan Kendaraan
    Route::get('/bantuan/chat', [ChatBantuanController::class, 'index'])->name('bantuan.chat');
    Route::post('/bantuan/chat/send', [ChatBantuanController::class, 'sendMessage'])->name('bantuan.chat.send');
    Route::get('/bantuan/bengkel/{id}', [ChatBantuanController::class, 'getBengkelDetails'])->name('bantuan.bengkel.detail');
    Route::post('/bantuan/bengkel/review', [ChatBantuanController::class, 'submitBengkelReview'])->name('bantuan.bengkel.review');
    Route::get('/bantuan/chat/history', [ChatBantuanController::class, 'getChatHistory'])->name('bantuan.chat.history');
    Route::delete('/bantuan/chat/{id}', [ChatBantuanController::class, 'deleteMessage'])->name('bantuan.chat.delete');

    Route::get('/akomodasi/{id}/detail', [AkomodasiController::class, 'detail'])->name('akomodasi.detail');
    Route::get('/akomodasi', [AkomodasiController::class, 'index'])->name('akomodasi.index');


    Route::get('/bantuan/peta-layanan', [PusatBantuanController::class, 'petaLayanan'])->name('bantuan.petaLayanan');
    Route::get('/home', [HomeController::class, 'index'])->name('user.home');
    Route::get('/produk/{id}', [DetailProdukController::class, 'show'])->name('produk.show');

    Route::post('/keranjang/tambah/{produk}', [KeranjangController::class, 'tambahKeranjang'])->name('user.tambahKeranjang');
    Route::post('/keranjang/{produkId}', [KeranjangController::class, 'addToKeranjang'])->name('user.tambahKeranjang');
    Route::get('/keranjang', [KeranjangController::class, 'viewKeranjang'])->name('keranjang.view');
    Route::delete('/keranjang/hapus/{id}', [KeranjangController::class, 'hapusKeranjang'])->name('hapus.keranjang');
    Route::post('/keranjang/update/{id}', [KeranjangController::class, 'updateJumlah'])->name('update.keranjang');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/direct', [CheckoutController::class, 'directCheckout'])->name('checkout.direct');
    Route::get('/checkout/metodePembayaran', [MetodePembayaranController::class, 'index'])->name('checkout.payment');
    Route::post('/checkout/process-metodePembayaran', [MetodePembayaranController::class, 'processOrder'])->name('checkout.processOrder');
    Route::get('/checkout/payment', [MetodePembayaranController::class, 'index'])->name('checkout.payment');



    Route::get('/payment/{id}', [PaymentController::class, 'payment'])->name('user.payment.payment');
    Route::post('/process-order', [PaymentController::class, 'processOrder'])->name('checkout.processOrder');
    Route::put('/user/payment/status/{payment}', [PaymentController::class, 'updatePaymentStatus']);
    Route::post('/update-payment-status/{orderId}', [PesananController::class, 'updatePaymentStatus'])->name('user.updatePaymentStatus');
    Route::post('/update-package/{id}', [PesananController::class, 'updatePackage'])->name('user.updatePackage');

    // Route::get('/user/tracking', [TrackingPacketController::class, 'index'])->name('user.tracking');

    Route::get('/user/pesanan', [PesananController::class, 'index'])->name('user.pesanan');
    Route::get('/product/buy-again/{orderId}', [ProdukController::class, 'buyAgain'])->name('user.product.buyAgain');

    Route::get('/profileUser', [ProfileUserController::class, 'showProfile'])->name('user.profile');
    Route::post('/profileUser/update', [ProfileUserController::class, 'updateProfile'])->name('user.profile.update');
});

// Rute untuk logout (hanya untuk pengguna yang sudah login)
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Routes untuk Penyedia Jasa
Route::prefix('penyedia-jasa')->name('penyedia-jasa.')->group(function () {
    // Routes untuk login/register (TANPA MIDDLEWARE)
    Route::get('/login', [App\Http\Controllers\PenyediaJasa\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\PenyediaJasa\AuthController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\PenyediaJasa\AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\PenyediaJasa\AuthController::class, 'register']);

    // Routes untuk penyedia jasa yang sudah login
    Route::middleware(['auth', 'penyedia_jasa'])->group(function () {
        Route::post('/logout', [App\Http\Controllers\PenyediaJasa\AuthController::class, 'logout'])->name('logout');

        // Dashboard route (redirect ke akomodasi create)
        Route::get('/dashboard', function () {
            return redirect()->route('penyedia-jasa.akomodasi.create');
        })->name('dashboard');

        // Routes untuk mengelola akomodasi
        Route::get('/akomodasi/create', [App\Http\Controllers\PenyediaJasa\AkomodasiController::class, 'create'])->name('akomodasi.create');
        Route::post('/akomodasi', [App\Http\Controllers\PenyediaJasa\AkomodasiController::class, 'store'])->name('akomodasi.store');
    });
});

// Route test untuk penyedia jasa (sementara)
Route::get('/test-penyedia-login', function () {
    return view('penyedia-jasa.auth.login');
});



require __DIR__ . '/auth.php';
