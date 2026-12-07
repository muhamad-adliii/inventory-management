<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'id_customer';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_customer', 'nama_customer', 'alamat', 'no_telp'];

    public function transaksiKeluar()
    {
        return $this->hasMany(TransaksiKeluar::class, 'id_customer', 'id_customer');
    }
    public function isAktif(): bool
    {
        return $this->transaksiKeluar()->exists();
    }   
}