<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\AlamatPengiriman;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Menampilkan riwayat transaksi user
     */
    public function index(Request $request) 
    {
        $itemuser = Auth::user();
        
        // Mengambil data order dengan relasi cart milik user yang sedang login
        $itemorder = Order::with('cart')
                    ->where('user_id', $itemuser->id)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

        $data = [
            'title'     => 'Riwayat Transaksi',
            'itemorder' => $itemorder,
            'itemuser'  => $itemuser
        ];

        // Pastikan variabel 'no' dikirim untuk penomoran tabel
        return view('transaksi.index', $data)->with('no', ($request->input('page', 1) - 1) * 10);
    }

    /**
     * Memproses pembuatan pesanan dari checkout
     */
    public function store(Request $request)
    {
        $itemuser = Auth::user();
        
        $itemcart = Cart::where('user_id', $itemuser->id)
                        ->where('status_cart', 'cart')
                        ->first();

        $itemalamat = AlamatPengiriman::where('user_id', $itemuser->id)
                                      ->where('status', 'utama')
                                      ->first();

        if (!$itemcart || !$itemalamat) {
            return back()->with('error', 'Keranjang kosong atau alamat belum diatur');
        }

        $input = [
            'cart_id'               => $itemcart->id,
            'user_id'               => $itemuser->id,
            'no_invoice'            => $itemcart->no_invoice,
            'alamat_pengiriman_id'  => $itemalamat->id,
            'status'                => 'pending',
            'nama_penerima'         => $itemalamat->nama_penerima,
            'no_tlp'                => $itemalamat->no_tlp,
            'alamat'                => $itemalamat->alamat,
            'provinsi'              => $itemalamat->provinsi,
            'kota'                  => $itemalamat->kota,
            'kecamatan'             => $itemalamat->kecamatan,
            'kelurahan'             => $itemalamat->kelurahan,
            'kodepos'               => $itemalamat->kodepos,
        ];

        Order::create($input);

        $itemcart->update(['status_cart' => 'checkout']);

        return redirect()->route('transaksi.index')->with('success', 'Pesanan berhasil dibuat');
    }
}