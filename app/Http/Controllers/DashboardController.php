<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $anggaran = \App\Models\Models\Anggaran::all();
        $labels = $anggaran->pluck('nama_kegiatan');
        $pagu = $anggaran->pluck('pagu_awal');
        $serapan = $anggaran->map(function($a) {
            return $a->pagu_awal - $a->sisa_pagu;
        });

        $dinas = \App\Models\Models\SPPD::with('pegawai')
            ->where('status', '!=', 'Selesai')
            ->get();

        return view('dashboard', compact('labels', 'pagu', 'serapan', 'dinas'));
    }
}
