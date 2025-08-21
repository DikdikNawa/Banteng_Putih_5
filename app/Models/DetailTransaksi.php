<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksis';

    protected $fillable = [
        'no_transaksi',
        'id_product',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    // Relasi: DetailTransaksi milik 1 Transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'no_transaksi', 'no_transaksi');
    }

    // Relasi: DetailTransaksi milik 1 Product
    public function produk()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id_product');
    }
}