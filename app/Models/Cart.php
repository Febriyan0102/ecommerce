<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';
    protected $fillable = [
        'user_id', 'no_invoice', 'status_cart', 'status_pembayaran',
        'status_pengiriman', 'no_resi', 'ekspedisi', 'subtotal',
        'ongkir', 'diskon', 'total',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detail() {
        return $this->hasMany(CartDetail::class, 'cart_id');
    }

    public function updatetotal($itemcart, $subtotal) {
        // Menggunakan properti objek lebih bersih daripada $this->attributes
        $this->subtotal = $itemcart->subtotal + $subtotal;
        $this->total = $itemcart->total + $subtotal;
        $this->save(); 
    }

    // app/Models/Order.php
public function cart()
{
    return $this->belongsTo(Cart::class, 'cart_id');
}
}