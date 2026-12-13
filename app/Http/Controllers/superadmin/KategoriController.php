<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Helpers\IdGenerator;
use App\Services\AuditLogger; // <-- Import AuditLogger
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori,nama_kategori',
        ]);

        DB::transaction(function () use ($validated) {
            $kategori = Kategori::create([
                'id_kategori' => IdGenerator::buat('kategori', 'id_kategori', 'KAT'),
                ...$validated,
            ]);

            // TAMBAHKAN AUDIT LOGGER
            AuditLogger::catat(
                'tambah_kategori',
                'kategori',
                $kategori->id_kategori,
                $kategori->nama_kategori,
                "Menambah kategori {$kategori->nama_kategori}"
            );
        });

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, string $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori,nama_kategori,' . $kategori->id_kategori . ',id_kategori',
        ]);

        DB::transaction(function () use ($kategori, $validated) {
            $namaLama = $kategori->nama_kategori;
            $kategori->update($validated);

            // TAMBAHKAN AUDIT LOGGER
            AuditLogger::catat(
                'edit_kategori',  // ← ubah dari 'ubah_kategori'
                'kategori',
                $kategori->id_kategori,
                $kategori->nama_kategori,
                "Mengubah kategori dari '{$namaLama}' menjadi '{$kategori->nama_kategori}'"
            );   
        });

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui');
    }

    // public function destroy(string $id)
    // {
    //     $kategori = Kategori::findOrFail($id);

    //     if ($kategori->produk()->exists()) {
    //         return redirect()->back()->with('error', 'Kategori masih digunakan oleh produk');
    //     }

    //     $idKategori = $kategori->id_kategori;
    //     $nama = $kategori->nama_kategori;

    //     try {
    //         DB::transaction(function () use ($kategori, $idKategori, $nama) {
    //             $kategori->delete();

    //             // TAMBAHKAN AUDIT LOGGER
    //             AuditLogger::catat(
    //                 'hapus_kategori',
    //                 'kategori',
    //                 $idKategori,
    //                 $nama,
    //                 "Menghapus kategori {$nama}"
    //             );
    //         });
    //     } catch (\Illuminate\Database\QueryException $e) {
    //         return redirect()->back()->with('error', 'Kategori gagal dihapus karena terikat dengan data lain');
    //     }

    //     return redirect()->back()->with('success', 'Kategori berhasil dihapus');
    // }
    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);

            if ($kategori->isAktif()) {
                return redirect()->back()
                    ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan atau tercatat dalam transaksi.');
            }

        $idKategori = $kategori->id_kategori;
        $nama = $kategori->nama_kategori;

        try {
            DB::transaction(function () use ($kategori, $idKategori, $nama) {
                $kategori->delete();
                AuditLogger::catat(
                    'hapus_kategori', 'kategori', $idKategori, $nama,
                    "Menghapus kategori {$nama}"
                );
            });
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()
                ->with('error', 'Kategori gagal dihapus karena terikat dengan data lain');
        }

        return redirect()->back()->with('success', 'Kategori berhasil dihapus');
    }   
}