<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Helpers\IdGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\AuditLogger;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('transaksiKeluar')
            ->orderBy('id_customer', 'asc');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('id_customer', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_customer', 'like', '%' . $request->search . '%')
                  ->orWhere('alamat', 'like', '%' . $request->search . '%')
                  ->orWhere('no_telp', 'like', '%' . $request->search . '%');
            });
        }

        $customer = $query->paginate(10)->withQueryString();

        $view = auth()->user()->role === 'admin'
            ? 'dashboard.admin.customer'
            : 'dashboard.superadmin.customer';

        return view($view, compact('customer'));
    }   

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'nama_customer' => 'required|string|max:100',
    //         'alamat' => 'nullable|string|max:255',
    //         'no_telp' => 'nullable|string|max:20',
    //     ]);

    //     DB::transaction(function () use ($validated) {
    //         Customer::create([
    //             'id_customer' => IdGenerator::buat('customer', 'id_customer', 'CUS'),
    //             ...$validated,
    //         ]);
    //     });

    //     return redirect()->back()->with('success', 'Customer berhasil ditambahkan');
    // }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_customer' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($validated) {
            $customer = Customer::create([
                'id_customer' => IdGenerator::buat('customer', 'id_customer', 'CUS'),
                ...$validated,
            ]);

            AuditLogger::catat(
                'tambah_customer',
                'customer',
                $customer->id_customer,
                $customer->nama_customer,
                "Menambah customer {$customer->nama_customer}"
            );
        });

        return redirect()->back()->with('success', 'Customer berhasil ditambahkan');
    }   

    // public function update(Request $request, string $id)
    // {
    //     $customer = Customer::findOrFail($id);

    //     $validated = $request->validate([
    //         'nama_customer' => 'required|string|max:100',
    //         'alamat' => 'nullable|string|max:255',
    //         'no_telp' => 'nullable|string|max:20',
    //     ]);

    //     $customer->update($validated);

    //     return redirect()->back()->with('success', 'Customer berhasil diperbarui');
    // }
    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);
        $validated = $request->validate([
            'nama_customer' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
        ]);

        $namaLama = $customer->nama_customer;
        $customer->update($validated);

        $pesan = ($namaLama !== $customer->nama_customer)
            ? "Mengubah customer dari '{$namaLama}' menjadi '{$customer->nama_customer}'"
            : "Memperbarui data customer {$customer->nama_customer}";

        AuditLogger::catat(
            'edit_customer',
            'customer',
            $customer->id_customer,
            $customer->nama_customer,
            $pesan
        );

        return redirect()->back()->with('success', 'Customer berhasil diperbarui');
    }   

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);

        if ($customer->transaksiKeluar()->exists()) {
            return redirect()->back()
                ->with('error', 'Customer tidak dapat dihapus karena tercatat dalam transaksi keluar.');
        }

        $idCustomer = $customer->id_customer;
        $nama = $customer->nama_customer;

        try {
            DB::transaction(function () use ($customer, $idCustomer, $nama) {
                $customer->delete();
                AuditLogger::catat(
                    'hapus_customer', 'customer', $idCustomer, $nama,
                    "Menghapus customer {$nama}"
                );
            });
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Customer gagal dihapus karena terikat dengan data lain');
        }

        return redirect()->back()->with('success', 'Customer berhasil dihapus');
    }   
}
