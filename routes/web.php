<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomepageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartDetailController;
use App\Http\Controllers\SlideshowController;
use App\Http\Controllers\ProdukPromoController;
use App\Http\Controllers\AlamatPengirimanController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/', [HomepageController::class, 'index']);
Route::get('/about', [HomepageController::class, 'about']);
Route::get('/kontak', [HomepageController::class, 'kontak']);
Route::get('/kategori', [HomepageController::class, 'kategori']);
Route::get('/kategori/{slug}', [HomepageController::class, 'kategoribyslug'])->name('kategori.slug');
Route::get('/produk', [HomepageController::class, 'produk'])->name('produk');
Route::get('/produk/{id}', [HomepageController::class, 'produkdetail'])->name('produk.detail');

/*
|--------------------------------------------------------------------------
| USER - CART, ALAMAT, CHECKOUT
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // CART
    Route::resource('cart', CartController::class);
    Route::resource('cartdetail', CartDetailController::class);

    // ALAMAT PENGIRIMAN (FIX ERROR route not defined)
    Route::resource('alamatpengiriman', AlamatPengirimanController::class);

    // CHECKOUT
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

    // KOSONGKAN CART
    Route::patch('/cart/kosongkan/{id}', [CartController::class, 'kosongkan'])
        ->name('cart.kosongkan');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('admin');

    // MASTER DATA
    Route::resource('kategori', KategoriController::class);
    Route::resource('produk', ProdukController::class);
    Route::resource('customer', CustomerController::class);
    Route::resource('transaksi', TransaksiController::class);

    // PRODUK PROMO
    Route::resource('promo', ProdukPromoController::class);

    // SLIDESHOW
    Route::resource('slideshow', SlideshowController::class);

    // IMAGE
    Route::get('image', [ImageController::class, 'index'])->name('image.index');
    Route::post('image', [ImageController::class, 'store'])->name('image.store');
    Route::delete('image/{id}', [ImageController::class, 'destroy'])->name('image.destroy');

    // IMAGE KATEGORI
    Route::post('imagekategori', [KategoriController::class, 'uploadimage'])->name('imagekategori.upload');
    Route::get('imagekategori', [KategoriController::class, 'imagekategori'])->name('imagekategori.index');
    Route::delete('imagekategori/{id}', [KategoriController::class, 'deleteimage'])->name('imagekategori.delete');

    // IMAGE PRODUK
    Route::post('produkimage', [ProdukController::class, 'uploadimage']);
    Route::delete('produkimage/{id}', [ProdukController::class, 'deleteimage']);

    // USER
    Route::get('/profil', [UserController::class, 'index'])->name('profil');
    Route::get('/setting', [UserController::class, 'setting'])->name('setting');

    // LAPORAN
    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index']);
    Route::get('/proseslaporan', [\App\Http\Controllers\LaporanController::class, 'proses']);
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
