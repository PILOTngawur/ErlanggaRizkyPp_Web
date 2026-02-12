<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    //
    protected $primaryKey = 'faktur';
    protected $fillable = ['faktur', 'no_pelanggan', 'tanggal_penjualan'];

    public $casts = ['tanggal_penjualan' => 'date'];

    public function pelanggans()
    {
        return $this->belongsTo(Pelanggan::class, 'no_pelanggan', 'no_pelanggan');
    }
}
