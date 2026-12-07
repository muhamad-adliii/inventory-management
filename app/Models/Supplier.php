<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_supplier', 'nama_supplier', 'alamat', 'no_hp', 'email'];

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_supplier', 'id_supplier');
    }
    public function isAktif(): bool
    {
        // Masih punya produk
        if ($this->produk()->exists()) return true;

        // Ada di transaksi masuk (retur juga lewat sini)
        return \App\Models\TransaksiMasuk::where('id_supplier', $this->id_supplier)->exists();
    }   
}