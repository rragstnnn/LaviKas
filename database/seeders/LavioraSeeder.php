<?php

namespace Database\Seeders;

use App\Models\JenisLayanan;
use App\Models\KategoriPengeluaran;
use Illuminate\Database\Seeder;

/**
 * Data awal Laviora Picture.
 * Aman dijalankan berulang (memakai firstOrCreate, tidak membuat data ganda):
 *   php artisan db:seed --class=LavioraSeeder
 */
class LavioraSeeder extends Seeder
{
    public function run()
    {
        $layanan = ['Studio Foto', 'Self Foto', 'Photobox', 'Cetak Foto'];

        foreach ($layanan as $nama) {
            JenisLayanan::firstOrCreate(['nama_layanan' => $nama]);
        }

        $kategori = [
            'Upah Karyawan',
            'Sewa Tempat',
            'Listrik dan Internet',
            'Cetak dan Bahan',
            'Perawatan Alat',
            'Promosi',
            'Lain-lain',
        ];

        foreach ($kategori as $nama) {
            KategoriPengeluaran::firstOrCreate(['nama_kategori' => $nama]);
        }
    }
}
