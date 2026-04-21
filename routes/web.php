<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\ViewsController;
use App\Http\Controllers\CartControllers; // Pastikan nama ini sama dengan nama file Controller kamu (pakai 's' atau tidak)
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\VerifikasiAdminController;
use App\Http\Controllers\DeviceModeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========================================
// 1. ROUTE PUBLIC (Tanpa Login)
// ========================================

// Redirect root ke login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Login & Register
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ========================================
// 2. ROUTE USER (Wajib Login)
// ========================================
Route::middleware(['auth'])->group(function () {

    // --- FITUR UTAMA ---
    Route::get('/katalog', [BookController::class, 'index'])->name('katalog');
    // category view uses new controller
    Route::get('/kategori/{slug}', [\App\Http\Controllers\CategoryController::class, 'show'])->name('kategori.show');
    Route::get('/buku/{id}', [\App\Http\Controllers\BookController::class, 'show'])->name('buku.detail');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::get('/riwayat/{id}', [RiwayatController::class, 'detail'])->name('riwayat.detail');

    Route::get('/profil', [ViewsController::class, 'index'])->name('profil');
    Route::get('/profil/edit', [ViewsController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ViewsController::class, 'update'])->name('profil.update');
    Route::post('/profil/toggle-dark-mode', [ViewsController::class, 'toggleDarkMode'])->name('profil.toggleDarkMode');

    // --- FITUR KERANJANG (CART) ---
Route::get('/keranjang', [CartControllers::class, 'index'])->name('keranjang');

    // Proses Tambah, Hapus, dan Checkout
    Route::post('/keranjang/add/{id}', [CartControllers::class, 'addToCart'])->name('keranjang.add');
    Route::delete('/keranjang/remove/{id}', [CartControllers::class, 'destroy'])->name('keranjang.remove');
    Route::post('/keranjang/generate-qr', [CartControllers::class, 'generateQrCode'])->name('keranjang.generateQr');
    Route::post('/keranjang/checkout', [CartControllers::class, 'checkout'])->name('keranjang.checkout');
    Route::post('/keranjang/verify', [CartControllers::class, 'verifyLoan'])->name('keranjang.verify');

    // Hapus item dari keranjang
    Route::delete('/keranjang/delete/{id}', [CartControllers::class, 'destroy'])->name('keranjang.destroy');

    // ========================================
    // TESTING/DEBUGGING: Device Mode Toggle
    // ========================================
    Route::post('/device/toggle', [DeviceModeController::class, 'toggle'])->name('device.toggle');
    Route::post('/device/set/{mode}', [DeviceModeController::class, 'setMode'])->name('device.set');
    Route::get('/device/mode', [DeviceModeController::class, 'getMode'])->name('device.mode');
});


// ========================================
// 3. ROUTE ADMIN (Wajib Login + Prefix Admin)
// ========================================
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard & Statistik
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [DashboardAdminController::class, 'getStatistics'])->name('statistics');

    // Verifikasi Peminjaman
    Route::get('/verifikasi', [VerifikasiAdminController::class, 'index'])->name('verifikasi');
    Route::post('/verifikasi/{id}/approve', [VerifikasiAdminController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{id}/reject', [VerifikasiAdminController::class, 'reject'])->name('verifikasi.reject');

    // Data Buku (Admin)
    Route::get('/books', [\App\Http\Controllers\Admin\BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [\App\Http\Controllers\Admin\BookController::class, 'create'])->name('books.create');
    Route::get('/books/{id}/edit', [\App\Http\Controllers\Admin\BookController::class, 'edit'])->name('books.edit');
    Route::post('/books', [\App\Http\Controllers\Admin\BookController::class, 'store'])->name('books.store');
    Route::put('/books/{id}', [\App\Http\Controllers\Admin\BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{id}', [\App\Http\Controllers\Admin\BookController::class, 'destroy'])->name('books.destroy');

    // Statistics
    Route::get('/statistics', [\App\Http\Controllers\Admin\StatisticsController::class, 'index'])->name('statistics');

    // Data Siswa (Users)
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Riwayat Peminjaman
    Route::get('/riwayat', [\App\Http\Controllers\Admin\RiwayatController::class, 'index'])->name('riwayat.index');
    Route::post('/riwayat/{id}/return', [\App\Http\Controllers\Admin\RiwayatController::class, 'markReturned'])->name('riwayat.return');
});


// ========================================
// 4. ROUTE DEVELOPMENT (Seed Data)
// ========================================
Route::get('/seed-data', function() {
    $books = [
        ['title' => 'Fisika Dasar Kelas XI', 'category' => 'Pelajaran'],
        ['title' => 'Laskar Pelangi', 'category' => 'Fiksi'],
        ['title' => 'Bumi Manusia', 'category' => 'Fiksi'],
        ['title' => 'Kisah Sukses Elon Musk', 'category' => 'Biografi'],
        ['title' => 'Mikroskop Digital', 'category' => 'Inventaris'],
    ];

    $count = 0;
    foreach ($books as $book) {
        $exists = App\Models\Katalog::where('title', $book['title'])->exists();
        if (!$exists) {
            App\Models\Katalog::create($book);
            $count++;
        }
    }
    return "✅ Inserted $count new books.";
})->name('seed.data');


// ========================================
// FALLBACK (Jika route tidak ketemu)
// ========================================
Route::fallback(function () {
    return redirect()->route('login');
});
