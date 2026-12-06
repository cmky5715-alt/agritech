<?php

namespace Database\Seeders;

use App\Models\Distributor;
use App\Models\Lahan;
use App\Models\Panen;
use App\Models\Pembayaran;
use App\Models\Pemupukan;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\Petani;
use App\Models\Produk;
use App\Models\Pupuk;
use App\Models\UlasanProduk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'Admin AgriTech', 'email' => 'admin@agritech.id', 'role' => 'admin'],
            ['name' => 'Manajer Rantai Pasok', 'email' => 'manajer@agritech.id', 'role' => 'manajer'],
            ['name' => 'H. Syamsul Bahri (Petani)', 'email' => 'petani@agritech.id', 'role' => 'petani'],
            ['name' => 'CV Minang Agro (Distributor)', 'email' => 'distributor@agritech.id', 'role' => 'distributor'],
        ];

        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'password' => Hash::make('password123'),
                    'role' => $acc['role'],
                    'is_active' => true,
                ]
            );
        }

        $petani1 = Petani::create(['nama_petani' => 'H. Syamsul Bahri', 'no_hp' => '081267112233', 'alamat' => 'Jorong Tabek, Kec. Pariangan, Tanah Datar', 'kelompok_tani' => 'Tani Makmur Pariangan']);
        $petani2 = Petani::create(['nama_petani' => 'Rizki Kurniawan', 'no_hp' => '081374556677', 'alamat' => 'Nagari Sungai Tarab, Tanah Datar', 'kelompok_tani' => 'Sinar Harapan Tani']);
        $petani3 = Petani::create(['nama_petani' => 'Siti Aminah', 'no_hp' => '082288990011', 'alamat' => 'Nagari Rao-Rao, Sungai Tarab', 'kelompok_tani' => 'Bundo Kanduang Agro']);

        $lahan1 = Lahan::create(['petani_id' => $petani1->id, 'lokasi' => 'Sawah Irigasi Blok A - Tabek', 'luas_hektar' => 2.50, 'jenis_tanah' => 'Aluvial Subur']);
        $lahan2 = Lahan::create(['petani_id' => $petani2->id, 'lokasi' => 'Ladang Hortikultura Lereng Merapi', 'luas_hektar' => 1.75, 'jenis_tanah' => 'Andosol Vulkanik']);
        $lahan3 = Lahan::create(['petani_id' => $petani3->id, 'lokasi' => 'Kebun Sayur Rao-Rao', 'luas_hektar' => 1.20, 'jenis_tanah' => 'Latosol']);

        $padi = Produk::create(['nama_produk' => 'Beras Solok / Padi Cisokan', 'kategori' => 'Pangan Pokok', 'satuan' => 'kg']);
        $cabai = Produk::create(['nama_produk' => 'Cabai Merah Keriting', 'kategori' => 'Hortikultura', 'satuan' => 'kg']);
        $bawang = Produk::create(['nama_produk' => 'Bawang Merah Sungai Tarab', 'kategori' => 'Hortikultura', 'satuan' => 'kg']);

        $pupuk1 = Pupuk::create(['nama_pupuk' => 'Urea Bersubsidi', 'jenis_pupuk' => 'Anorganik', 'stok_kg' => 1500, 'harga_per_kg' => 2500, 'deskripsi' => 'Pupuk nitrogen fase vegetatif.']);
        $pupuk2 = Pupuk::create(['nama_pupuk' => 'NPK Phonska 15-15-15', 'jenis_pupuk' => 'Majemuk', 'stok_kg' => 1200, 'harga_per_kg' => 3200, 'deskripsi' => 'Pupuk majemuk berimbang.']);

        Pemupukan::create(['lahan_id' => $lahan1->id, 'pupuk_id' => $pupuk1->id, 'tanggal_pemupukan' => now()->subDays(20), 'jumlah_kg' => 150, 'catatan' => 'Pemupukan susulan 1.']);
        Pemupukan::create(['lahan_id' => $lahan2->id, 'pupuk_id' => $pupuk2->id, 'tanggal_pemupukan' => now()->subDays(12), 'jumlah_kg' => 100, 'catatan' => 'Fase pembungaan cabai.']);

        $panen1 = Panen::create(['lahan_id' => $lahan1->id, 'produk_id' => $padi->id, 'tanggal_panen' => now()->subDays(5), 'jumlah' => 3200, 'harga_per_satuan' => 12500, 'kualitas' => 'A']);
        $panen2 = Panen::create(['lahan_id' => $lahan2->id, 'produk_id' => $cabai->id, 'tanggal_panen' => now()->subDays(3), 'jumlah' => 850, 'harga_per_satuan' => 38000, 'kualitas' => 'A']);
        $panen3 = Panen::create(['lahan_id' => $lahan3->id, 'produk_id' => $bawang->id, 'tanggal_panen' => now()->subDays(2), 'jumlah' => 1100, 'harga_per_satuan' => 28000, 'kualitas' => 'B']);

        $dist1 = Distributor::create(['nama_distributor' => 'CV. Minang Agro Distribusi', 'no_hp' => '08116612345', 'alamat' => 'Jl. Bypass KM 12, Padang', 'jenis_usaha' => 'Grosir Pasar Induk']);
        $dist2 = Distributor::create(['nama_distributor' => 'PT. Segar Nusantara Retail', 'no_hp' => '08127598765', 'alamat' => 'Jl. Sudirman No. 45, Bukittinggi', 'jenis_usaha' => 'Supermarket & Retail']);

        $pesanan1 = Pesanan::create(['distributor_id' => $dist1->id, 'panen_id' => $panen1->id, 'tanggal_pesan' => now()->subDays(4), 'jumlah_pesan' => 1000, 'total_harga' => 12500000, 'status' => 'selesai']);
        Pembayaran::create(['pesanan_id' => $pesanan1->id, 'metode_pembayaran' => 'Transfer Bank Nagari', 'jumlah_bayar' => 12500000, 'tanggal_bayar' => now()->subDays(3), 'status_bayar' => 'lunas', 'keterangan' => 'Lunas VA']);
        Pengiriman::create(['pesanan_id' => $pesanan1->id, 'nama_kurir' => 'Andri Pratama', 'plat_kendaraan' => 'BA 8912 EK', 'tanggal_kirim' => now()->subDays(3), 'tanggal_tiba' => now()->subDays(2), 'status_kirim' => 'tiba']);

        $pesanan2 = Pesanan::create(['distributor_id' => $dist2->id, 'panen_id' => $panen2->id, 'tanggal_pesan' => now()->subDays(1), 'jumlah_pesan' => 300, 'total_harga' => 11400000, 'status' => 'dikirim']);
        Pembayaran::create(['pesanan_id' => $pesanan2->id, 'metode_pembayaran' => 'Transfer BCA', 'jumlah_bayar' => 11400000, 'tanggal_bayar' => now()->subDays(1), 'status_bayar' => 'lunas', 'keterangan' => 'Lunas penuh']);
        Pengiriman::create(['pesanan_id' => $pesanan2->id, 'nama_kurir' => 'Budi Santoso', 'plat_kendaraan' => 'BA 9021 LP', 'tanggal_kirim' => now(), 'tanggal_tiba' => null, 'status_kirim' => 'dalam_perjalanan']);

        UlasanProduk::create(['produk_id' => $padi->id, 'distributor_id' => $dist1->id, 'rating' => 5, 'komentar' => 'Beras bersih, bulir utuh, pengiriman tepat waktu.']);
        UlasanProduk::create(['produk_id' => $cabai->id, 'distributor_id' => $dist2->id, 'rating' => 5, 'komentar' => 'Cabai segar baru petik, kualitas Grade A memuaskan.']);
    }
}
