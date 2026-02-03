<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'cart_id', 'user_id', 'no_invoice', 'alamat_pengiriman_id', 
        'status', 'nama_penerima', 'no_tlp', 'alamat', 
        'provinsi', 'kota', 'kecamatan', 'kelurahan', 'kodepos',
    ];

    /**
     * PERBAIKAN: Tambahkan relasi ini
     * Menghubungkan Order ke Model Cart
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    /**
     * Opsional: Menghubungkan Order ke Model User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}