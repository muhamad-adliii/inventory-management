<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount('produk')
            ->orderBy('id_kategori', 'asc')
            ->paginate(10)
            ->withQueryString();

        $kategori->getCollection()->transform(function ($item) {
            $item->status_aktif = $item->isAktif();
            return $item;
        });

        return view('dashboard.admin.kategori', compact('kategori'));
    }
}   