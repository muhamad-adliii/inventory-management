<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_produk', 'nama_produk', 'harga_jual', 'stok', 'stok_minimum', 'satuan', 
        'deskripsi', 'path_gambar', 'lokasi_rak', 'id_kategori', 'id_supplier'
    ];

    // Relasi
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }
    public function isAktif(): bool
    {
        return \App\Models\DetailTransaksiMasuk::where('id_produk', $this->id_produk)->exists()
            || \App\Models\DetailTransaksiKeluar::where('id_produk', $this->id_produk)->exists()
            || \App\Models\DetailRetur::where('id_produk', $this->id_produk)->exists();
    }   
}