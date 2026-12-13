<?php

use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProdukController;
use App\Models\Produk;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'actionLogin'])->name('login.action');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', function () {
    return view('page.contact');
});
Route::get('/about', function () {
    return view('page.about');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        $totalProduk   = Produk::count();
        $totalKategori = Produk::distinct('kategori')->count('kategori');
        $rataHarga     = Produk::avg('harga') ?? 0;

        $perKategori = Produk::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $produkHarga = Produk::orderBy('harga', 'desc')
            ->take(8)
            ->pluck('harga', 'nama_produk');

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'rataHarga',
            'perKategori',
            'produkHarga'
        ));
    })->name('dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/produk/pdf', [AdminProdukController::class, 'exportPdf'])->name('produk.pdf');
    Route::resource('/produk', AdminProdukController::class)->names('produk');
});

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
