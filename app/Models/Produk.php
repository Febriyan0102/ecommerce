<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';
    protected $fillable = [
        'kategori_id',
        'user_id',
        'kode_produk',
        'nama_produk',
        'slug_produk',
        'deskripsi_produk',
        'foto',
        'qty',
        'satuan',
        'harga',
        'status',
    ];

    public function kategori() {
        // Ubah dari 'App\Kategori' menjadi 'App\Models\Kategori'
        return $this->belongsTo('App\Models\Kategori', 'kategori_id');
    }

    public function user() {
        // Ubah dari 'App\User' menjadi 'App\Models\User' (atau App\Models\User tergantung lokasi model User Anda)
        return $this->belongsTo('App\Models\User', 'user_id');
    }

   public function images() {
    return $this->hasMany(ProdukImage::class, 'produk_id');
}
}
