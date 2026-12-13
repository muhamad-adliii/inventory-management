<?php

namespace App\Http\Controllers\Superadmin;

use App\Helpers\IdGenerator;
use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{  
    public function index(Request $request)
    {
        $query = Supplier::withCount('produk')
            ->orderBy('id_supplier', 'asc');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('id_supplier', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_supplier', 'like', '%' . $request->search . '%')
                  ->orWhere('alamat', 'like', '%' . $request->search . '%');
            });
        }

        $supplier = $query->paginate(10)->withQueryString();

        $supplier->getCollection()->each(function ($item) {
            $item->status_aktif = $item->isAktif();
        });

        return view('dashboard.superadmin.supplier', compact('supplier'));
    }   

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        DB::transaction(function () use ($validated) {
            $supplier = Supplier::create([
                'id_supplier' => IdGenerator::buat('supplier', 'id_supplier', 'SUP'),
                ...$validated,
            ]);


            AuditLogger::catat(
                'tambah_supplier',
                'supplier',
                $supplier->id_supplier,
                $supplier->nama_supplier,
                "Menambah supplier {$supplier->nama_supplier}"
            );
        });

        return redirect()->back()->with('success', 'Supplier berhasil ditambahkan');
    }

    // public function update(Request $request, string $id)
    // {
    //     $supplier = Supplier::findOrFail($id);

    //     $validated = $request->validate([
    //         'nama_supplier' => 'required|string|max:100',
    //         'alamat' => 'nullable|string|max:255',
    //         'no_hp' => 'nullable|string|max:20',
    //         'email' => 'nullable|email|max:100',
    //     ]);

    //     $supplier->update($validated);

    //     return redirect()->back()->with('success', 'Supplier berhasil diperbarui');
    // }
    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        $namaLama = $supplier->nama_supplier;
        $supplier->update($validated);

        $pesan = ($namaLama !== $supplier->nama_supplier)
            ? "Mengubah supplier dari '{$namaLama}' menjadi '{$supplier->nama_supplier}'"
            : "Memperbarui data supplier {$supplier->nama_supplier}";

        AuditLogger::catat(
            'edit_supplier',
            'supplier',
            $supplier->id_supplier,
            $supplier->nama_supplier,
            $pesan
        );

        return redirect()->back()->with('success', 'Supplier berhasil diperbarui');
    }   

    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        if ($supplier->isAktif()) {
            return redirect()->back()
                ->with('error', 'Supplier tidak dapat dihapus karena masih digunakan atau tercatat dalam transaksi.');
        }

        $idSupplier = $supplier->id_supplier;
        $nama = $supplier->nama_supplier;

        try {
            DB::transaction(function () use ($supplier, $idSupplier, $nama) {
                $supplier->delete();
                AuditLogger::catat(
                    'hapus_supplier', 'supplier', $idSupplier, $nama,
                    "Menghapus supplier {$nama}"
                );
            });
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Supplier gagal dihapus karena terikat dengan data lain');
        }

        return redirect()->back()->with('success', 'Supplier berhasil dihapus');
    }   
}