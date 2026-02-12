<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    //
    protected $table = 'pelanggans';
    protected $primaryKey = 'no_pelanggan';

    protected $fillable = ['no_pelanggan', 'nama_pelanggan', 'alamat'];

    public function penjualans(){
        return $this->hasMany(Penjualan::class, 'no_pelanggan', 'no_pelanggan');
    }
}
