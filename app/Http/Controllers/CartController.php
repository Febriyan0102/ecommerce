<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\AlamatPengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Menampilkan halaman keranjang belanja (Shopping Cart)
     */
    public function index(Request $request)
    {
        $itemuser = $request->user();
        
        // Ambil data cart yang statusnya masih 'cart' milik user yang login
        $itemcart = Cart::where('user_id', $itemuser->id)
                        ->where('status_cart', 'cart')
                        ->first();

        if ($itemcart) {
            $data = [
                'title' => 'Shopping Cart',
                'itemcart' => $itemcart,
                'no' => 1
            ];
            return view('cart.index', $data);            
        } else {
            // Jika cart kosong, arahkan kembali ke halaman produk dengan pesan
            return redirect()->route('produk')->with('error', 'Keranjang belanja Anda masih kosong');
        }
    }

    /**
     * Menampilkan halaman Checkout
     */
    public function checkout(Request $request)
    {
        $itemuser = $request->user();

        // Ambil data cart yang aktif
        $itemcart = Cart::where('user_id', $itemuser->id)
                        ->where('status_cart', 'cart')
                        ->first();

        // Ambil alamat pengiriman yang disetel sebagai 'utama'
        $itemalamatpengiriman = AlamatPengiriman::where('user_id', $itemuser->id)
                                                ->where('status', 'utama')
                                                ->first();

        if ($itemcart && $itemcart->detail->count() > 0) {
            $data = [
                'title' => 'Checkout',
                'itemcart' => $itemcart,
                'itemalamatpengiriman' => $itemalamatpengiriman,
                'no' => 1
            ];
            return view('cart.checkout', $data);
        } else {
            // Jika mencoba akses checkout tapi cart kosong
            return redirect()->route('cart.index')->with('error', 'Tidak ada item untuk di-checkout');
        }
    }

    /**
     * Mengosongkan seluruh isi keranjang belanja
     */
    public function kosongkan($id)
    {
        $itemcart = Cart::findOrFail($id);
        
        // Pastikan hanya pemilik cart yang bisa mengosongkan
        if ($itemcart->user_id != Auth::id()) {
            return abort(403);
        }

        // Hapus semua detail item di dalam cart
        $itemcart->detail()->delete();

        // Update total, subtotal, dan diskon menjadi 0
        // Asumsi: Anda memiliki method updatetotal di Model Cart
        $itemcart->update([
            'subtotal' => 0,
            'total' => 0,
            'diskon' => 0
        ]);

        return back()->with('success', 'Keranjang belanja berhasil dikosongkan');
    }

    /**
     * Fungsi Store, Show, Edit, Update, Destroy bisa ditambahkan 
     * sesuai kebutuhan jika menggunakan Route::resource
     */
}