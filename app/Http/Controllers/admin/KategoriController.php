<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
        {
            $query = Kategori::orderBy('id_kategori', 'asc');

            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('id_kategori', 'like', '%' . $request->search . '%')
                      ->orWhere('nama_kategori', 'like', '%' . $request->search . '%');
                });
            }

            $kategori = $query
                ->withCount(['produk' => function ($q) {
                    $q->whereHas('detailTransaksiMasuk')
                      ->orWhereHas('detailTransaksiKeluar')
                      ->orWhereHas('detailRetur');
                }])
                ->paginate(10)
                ->withQueryString();

            // Set status_aktif di luar chain
            $kategori->getCollection()->each(function ($k) {
                $k->status_aktif = $k->produk_count > 0;
            });   

            $view = auth()->user()->role === 'admin'
                ? 'dashboard.admin.kategori'
                : 'dashboard.superadmin.kategori';

            return view($view, compact('kategori'));
        }    
}   