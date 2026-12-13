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
    // app/Models/Supplier.php

    public function isAktif(): bool
    {
        if ($this->produk()->exists()) return true;

        $idSupplier = $this->id_supplier;

        return \App\Models\TransaksiMasuk::where('id_supplier', $idSupplier)->exists()
            || \App\Models\DetailRetur::whereHas('produk', function ($q) use ($idSupplier) {
                $q->where('id_supplier', $idSupplier);
            })->exists();
    }   
}