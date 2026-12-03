<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== AKUN =====
        Akun::create([
            'id_akun'  => 'SADM001',
            'nama'     => 'Adli Akbar',
            'username' => 'superadmin123',
            'password' => Hash::make('superadmin123'),
            'role'     => 'superadmin',  
        ]);

        Akun::create([
            'id_akun'  => 'ADM001',
            'nama'     => 'Restu Aji Prasetyo',
            'username' => 'admin123',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // ===== KATEGORI =====
        Kategori::create(['id_kategori' => 'KAT001', 'nama_kategori' => 'Minuman']);
        Kategori::create(['id_kategori' => 'KAT002', 'nama_kategori' => 'Makanan']);
        Kategori::create(['id_kategori' => 'KAT003', 'nama_kategori' => 'Alat Tulis']);
        Kategori::create(['id_kategori' => 'KAT004', 'nama_kategori' => 'Peralatan Kantor']);
        Kategori::create(['id_kategori' => 'KAT005', 'nama_kategori' => 'Peralatan Rumah Tangga']);
        Kategori::create(['id_kategori' => 'KAT006', 'nama_kategori' => 'Pembersih & Kebersihan']);
        Kategori::create(['id_kategori' => 'KAT007', 'nama_kategori' => 'Kesehatan & Farmasi']);
        Kategori::create(['id_kategori' => 'KAT008', 'nama_kategori' => 'Elektronik & Aksesoris']);
        Kategori::create(['id_kategori' => 'KAT009', 'nama_kategori' => 'Peralatan Dapur']);
        Kategori::create(['id_kategori' => 'KAT010', 'nama_kategori' => 'Peralatan Listrik']);
        Kategori::create(['id_kategori' => 'KAT011', 'nama_kategori' => 'Bahan Baku']);
        Kategori::create(['id_kategori' => 'KAT012', 'nama_kategori' => 'Spare Part & Komponen']);
        Kategori::create(['id_kategori' => 'KAT013', 'nama_kategori' => 'Peralatan Bangunan']);
        Kategori::create(['id_kategori' => 'KAT014', 'nama_kategori' => 'Kosmetik & Perawatan']);
        Kategori::create(['id_kategori' => 'KAT015', 'nama_kategori' => 'Peralatan Keamanan']);
        Kategori::create(['id_kategori' => 'KAT016', 'nama_kategori' => 'Peralatan Pendingin']);   

        // ===== SUPPLIER =====
        Supplier::create([
            'id_supplier' => 'SUP001',
            'nama_supplier' => 'PT Sumber Makmur',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta',
            'no_hp' => '0211234567',
            'email' => 'sumber@makmur.com',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP002',
            'nama_supplier' => 'CV Berkah Jaya',
            'alamat' => 'Jl. Sudirman No. 2, Bandung',
            'no_hp' => '0227654321',
            'email' => 'berkah@jaya.com',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP003',
            'nama_supplier' => 'PT Indo Distribusi Nusantara',
            'alamat' => 'Jl. Gatot Subroto No. 45, Surabaya',
            'no_hp' => '0315567890',
            'email' => 'info@indodistribusi.co.id',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP004',
            'nama_supplier' => 'CV Maju Bersama',
            'alamat' => 'Jl. Ahmad Yani No. 12, Semarang',
            'no_hp' => '0248899001',
            'email' => 'admin@majubersama.com',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP005',
            'nama_supplier' => 'PT Abadi Sejahtera Group',
            'alamat' => 'Jl. Veteran No. 88, Yogyakarta',
            'no_hp' => '02743322110',
            'email' => 'cs@abadijahtera.co.id',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP006',
            'nama_supplier' => 'CV Rejeki Sentosa',
            'alamat' => 'Jl. Jend. Sudirman No. 3, Medan',
            'no_hp' => '0614567890',
            'email' => 'order@rejekisentosa.com',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP007',
            'nama_supplier' => 'PT Global Sinar Abadi',
            'alamat' => 'Jl. Imam Bonjol No. 21, Makassar',
            'no_hp' => '0411234567',
            'email' => 'contact@globalsinar.co.id',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP008',
            'nama_supplier' => 'CV Amanah Trading',
            'alamat' => 'Jl. Kartini No. 15, Palembang',
            'no_hp' => '0711889900',
            'email' => 'sales@amanahtrading.com',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP009',
            'nama_supplier' => 'PT Prima Logistik Indonesia',
            'alamat' => 'Jl. Diponegoro No. 77, Denpasar',
            'no_hp' => '0361445566',
            'email' => 'info@primalogistik.co.id',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP010',
            'nama_supplier' => 'CV Berkah Pangan Nusantara',
            'alamat' => 'Jl. Raya Bogor KM 30, Depok',
            'no_hp' => '02177889900',
            'email' => 'order@berkahpangan.com',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP011',
            'nama_supplier' => 'PT Teknologi Maju Jaya',
            'alamat' => 'Jl. Ciledug Raya No. 5, Tangerang',
            'no_hp' => '0215998877',
            'email' => 'sales@tmj-tech.co.id',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP012',
            'nama_supplier' => 'CV Sumber Rejeki Abadi',
            'alamat' => 'Jl. KH. Wahid Hasyim No. 10, Bekasi',
            'no_hp' => '02189001122',
            'email' => 'admin@sumberrejeki.com',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP013',
            'nama_supplier' => 'PT Nusantara Food & Beverage',
            'alamat' => 'Jl. Raya Cileungsi No. 100, Bogor',
            'no_hp' => '02513889900',
            'email' => 'info@nusantarafb.co.id',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP014',
            'nama_supplier' => 'CV Berkah Elektronik',
            'alamat' => 'Jl. Margonda Raya No. 55, Depok',
            'no_hp' => '02175544332',
            'email' => 'order@berkahelk.com',
        ]);
        Supplier::create([
            'id_supplier' => 'SUP015',
            'nama_supplier' => 'PT Karya Mandiri Sejahtera',
            'alamat' => 'Jl. Soekarno Hatta No. 8, Depok',
            'no_hp' => '02175998877',
            'email' => 'cs@karyamandiri.co.id',
        ]);   

        // ===== CUSTOMER =====
        Customer::create([
            'id_customer' => 'CUS001',
            'nama_customer' => 'Toko Sejahtera',
            'alamat' => 'Jl. Pasar Baru No. 10, Jakarta',
            'no_telp' => '081234567890',
        ]);
        Customer::create([
            'id_customer' => 'CUS002',
            'nama_customer' => 'Warung Bu Siti',
            'alamat' => 'Jl. Kampung Baru No. 5, Bandung',
            'no_telp' => '081298765432',
        ]);
        Customer::create([
            'id_customer' => 'CUS003',
            'nama_customer' => 'Minimarket Berkah',
            'alamat' => 'Jl. Ahmad Yani No. 23, Surabaya',
            'no_telp' => '081356789012',
        ]);
        Customer::create([
            'id_customer' => 'CUS004',
            'nama_customer' => 'Kedai Kopi Senja',
            'alamat' => 'Jl. Melati No. 7, Yogyakarta',
            'no_telp' => '085712345678',
        ]);
        Customer::create([
            'id_customer' => 'CUS005',
            'nama_customer' => 'Toko Kelontong Makmur',
            'alamat' => 'Jl. Diponegoro No. 45, Semarang',
            'no_telp' => '082145678901',
        ]);
        Customer::create([
            'id_customer' => 'CUS006',
            'nama_customer' => 'Restoran Sederhana',
            'alamat' => 'Jl. Sultan Hasanuddin No. 12, Makassar',
            'no_telp' => '085234567890',
        ]);
        Customer::create([
            'id_customer' => 'CUS007',
            'nama_customer' => 'Warung Makan Bu Rina',
            'alamat' => 'Jl. Merdeka No. 33, Medan',
            'no_telp' => '081456789012',
        ]);
        Customer::create([
            'id_customer' => 'CUS008',
            'nama_customer' => 'Toko Sumber Rejeki',
            'alamat' => 'Jl. Kartini No. 18, Palembang',
            'no_telp' => '081987654321',
        ]);
        Customer::create([
            'id_customer' => 'CUS009',
            'nama_customer' => 'Kafe Angkringan 99',
            'alamat' => 'Jl. Cendana No. 5, Denpasar',
            'no_telp' => '081923456789',
        ]);
        Customer::create([
            'id_customer' => 'CUS010',
            'nama_customer' => 'Toko Bangunan Jaya',
            'alamat' => 'Jl. Raya Bogor KM 28, Depok',
            'no_telp' => '081678901234',
        ]);
        Customer::create([
            'id_customer' => 'CUS011',
            'nama_customer' => 'Minimarket Sari Melati',
            'alamat' => 'Jl. Ciledug Raya No. 12, Tangerang',
            'no_telp' => '081398765432',
        ]);
        Customer::create([
            'id_customer' => 'CUS012',
            'nama_customer' => 'Warung Sembako Pak Dedi',
            'alamat' => 'Jl. KH. Wahid Hasyim No. 22, Bekasi',
            'no_telp' => '085612347890',
        ]);
        Customer::create([
            'id_customer' => 'CUS013',
            'nama_customer' => 'Toko Obat Sehat Sentosa',
            'alamat' => 'Jl. Gatot Subroto No. 60, Surabaya',
            'no_telp' => '081245678901',
        ]);
        Customer::create([
            'id_customer' => 'CUS014',
            'nama_customer' => 'Katering Bu Yati',
            'alamat' => 'Jl. Veteran No. 15, Yogyakarta',
            'no_telp' => '087890123456',
        ]);
        Customer::create([
            'id_customer' => 'CUS015',
            'nama_customer' => 'Toko Elektronik Sinar',
            'alamat' => 'Jl. Margonda Raya No. 30, Depok',
            'no_telp' => '081123456789',
        ]);   

        // ===== PRODUK =====
        Produk::create([
            'id_produk'   => 'PRD001',
            'nama_produk' => 'Teh Botol Sosro 350ml',
            'harga_jual'       => 5000,
            'stok'        => 0,
            'satuan'      => 'pcs',
            'deskripsi'   => 'Teh botol kemasan 350ml',
            'id_kategori' => 'KAT001',
            'id_supplier' => 'SUP001',
        ]);
        Produk::create([
            'id_produk'   => 'PRD002',
            'nama_produk' => 'Indomie Goreng',
            'harga_jual'       => 3500,
            'stok'        => 0,
            'satuan'      => 'pcs',
            'deskripsi'   => 'Mie instan goreng',
            'id_kategori' => 'KAT002',
            'id_supplier' => 'SUP002',
        ]);
    }
}