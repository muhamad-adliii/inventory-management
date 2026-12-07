<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_kategori',
        'nama_kategori',
    ];
    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_kategori', 'id_kategori');
    }
    public function isAktif(): bool
    {
        // Masih punya produk → Aktif (gak bisa dihapus, FK constraint)
        if ($this->produk()->exists()) return true;

        // Gak punya produk, cek riwayat transaksi
        $produkIds = $this->produk()->pluck('id_produk');
        if ($produkIds->isEmpty()) return false;

        return \App\Models\DetailTransaksiMasuk::whereIn('id_produk', $produkIds)->exists()
            || \App\Models\DetailTransaksiKeluar::whereIn('id_produk', $produkIds)->exists()
            || \App\Models\DetailRetur::whereIn('id_produk', $produkIds)->exists();
    }         
}