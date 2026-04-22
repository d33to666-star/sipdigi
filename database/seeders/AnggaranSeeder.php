<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Anggaran;

class AnggaranSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['kode_kegiatan' => 'DPA-001', 'nama_kegiatan' => 'Workshop Digitalisasi', 'pagu_awal' => 50000000, 'sisa_pagu' => 50000000],
            ['kode_kegiatan' => 'DPA-002', 'nama_kegiatan' => 'Pelatihan Peningkatan SDM', 'pagu_awal' => 75000000, 'sisa_pagu' => 75000000],
            ['kode_kegiatan' => 'DPA-003', 'nama_kegiatan' => 'Pengadaan Alat', 'pagu_awal' => 100000000, 'sisa_pagu' => 100000000],
        ];

        foreach ($items as $i) {
            Anggaran::create($i);
        }
    }
}
