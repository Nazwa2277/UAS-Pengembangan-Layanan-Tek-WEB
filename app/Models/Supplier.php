<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $fillable = ['nama_supplier', 'alamat', 'telepon', 'email'];

    public function produk()
    {
        return $this->hasMany(Produk::class, 'supplier_id');
    }
}
