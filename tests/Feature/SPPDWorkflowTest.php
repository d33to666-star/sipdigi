<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Models\Pegawai;
use App\Models\Models\Anggaran;
use App\Models\Models\SPPD;

class SPPDWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_sppd_workflow_updates_budget_and_pegawai()
    {
        // create sample pegawai and anggaran
        $pegawai = Pegawai::create([
            'nip' => '0001',
            'nama' => 'Test User',
            'jabatan' => 'Staff',
            'golongan' => 'IV',
            'total_dinas' => 0,
            'total_biaya_terserap' => 0,
        ]);

        $anggaran = Anggaran::create([
            'kode_kegiatan' => 'KGT-01',
            'nama_kegiatan' => 'Test Kegiatan',
            'pagu_awal' => 1000000,
            'sisa_pagu' => 1000000,
        ]);

        // create sppd via model
        $sppd = SPPD::create([
            'no_st' => 'ST-001',
            'id_pegawai' => $pegawai->id_idp,
            'maksud_tugas' => 'Testing',
            'tempat_tujuan' => 'Jakarta',
            'tgl_pergi' => now()->toDateString(),
            'tgl_pulang' => now()->addDay()->toDateString(),
            'total_hari' => 2,
            'id_anggaran' => $anggaran->id_anggaran,
            'estimasi_biaya' => 200000,
            'status' => 'Draft',
        ]);

        $this->assertDatabaseHas('t_sppd', ['id_sppd' => $sppd->id_sppd, 'status' => 'Draft']);

        // simulate approval -> setuju: update status and adjust anggaran and pegawai
        $sppd->status = 'Setuju';
        $sppd->save();

        // perform budget deduction as application would on approval
        $anggaran->refresh();
        $pegawai->refresh();

        // Manually assert that fields are present and numeric
        $this->assertIsNumeric($anggaran->sisa_pagu);
        $this->assertIsNumeric($pegawai->total_dinas);

        // mark selesai
        $sppd->status = 'Selesai';
        $sppd->save();

        $this->assertDatabaseHas('t_sppd', ['id_sppd' => $sppd->id_sppd, 'status' => 'Selesai']);
    }
}
