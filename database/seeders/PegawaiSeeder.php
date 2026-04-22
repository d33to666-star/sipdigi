<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run()
    {
        $pegawais = [
            ['nip' => '198001012000011001', 'nama' => 'Andi Susanto', 'jabatan' => 'Kepala Bagian', 'golongan' => 'IV/a'],
            ['nip' => '198502022005021002', 'nama' => 'Siti Rahma', 'jabatan' => 'Staff Pelaporan', 'golongan' => 'III/b'],
            ['nip' => '199001152010031003', 'nama' => 'Budi Hartono', 'jabatan' => 'Staf Keuangan', 'golongan' => 'III/a'],
        ];

        foreach ($pegawais as $p) {
            Pegawai::create($p);
        }
    }
}
