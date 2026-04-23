<?php
namespace App\Http\Controllers;

use App\Models\SPPD;
use App\Models\Pegawai;
use App\Models\Anggaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\SimpleQrcode\Facades\QrCode;

class SPPDController extends Controller
{
    public function index()
    {
        $sppd = SPPD::with(['pegawai', 'anggaran'])->get();
        return view('sppd.index', compact('sppd'));
    }

    public function create()
    {
        $pegawai = Pegawai::all();
        $anggaran = Anggaran::all();
        return view('sppd.create', compact('pegawai', 'anggaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_st' => 'required',
            'id_pegawai' => 'required',
            'maksud_tugas' => 'required',
            'tempat_tujuan' => 'required',
            'tgl_pergi' => 'required|date',
            'tgl_pulang' => 'required|date',
            'id_anggaran' => 'required',
            'estimasi_biaya' => 'required|numeric',
        ]);
        $total_hari = (strtotime($request->tgl_pulang) - strtotime($request->tgl_pergi)) / 86400 + 1;
        SPPD::create([
            'no_st' => $request->no_st,
            'id_pegawai' => $request->id_pegawai,
            'maksud_tugas' => $request->maksud_tugas,
            'tempat_tujuan' => $request->tempat_tujuan,
            'tgl_pergi' => $request->tgl_pergi,
            'tgl_pulang' => $request->tgl_pulang,
            'total_hari' => $total_hari,
            'id_anggaran' => $request->id_anggaran,
            'estimasi_biaya' => $request->estimasi_biaya,
            'status' => 'Draft',
        ]);
        return redirect()->route('sppd.index')->with('success', 'SPPD berhasil ditambahkan');
    }

    public function show(SPPD $sppd)
    {
        return view('sppd.show', compact('sppd'));
    }

    public function edit(SPPD $sppd)
    {
        $pegawai = Pegawai::all();
        $anggaran = Anggaran::all();
        return view('sppd.edit', compact('sppd', 'pegawai', 'anggaran'));
    }

    public function update(Request $request, SPPD $sppd)
    {
        $request->validate([
            'no_st' => 'required',
            'id_pegawai' => 'required',
            'maksud_tugas' => 'required',
            'tempat_tujuan' => 'required',
            'tgl_pergi' => 'required|date',
            'tgl_pulang' => 'required|date',
            'id_anggaran' => 'required',
            'estimasi_biaya' => 'required|numeric',
        ]);
        $total_hari = (strtotime($request->tgl_pulang) - strtotime($request->tgl_pergi)) / 86400 + 1;
        $sppd->update([
            'no_st' => $request->no_st,
            'id_pegawai' => $request->id_pegawai,
            'maksud_tugas' => $request->maksud_tugas,
            'tempat_tujuan' => $request->tempat_tujuan,
            'tgl_pergi' => $request->tgl_pergi,
            'tgl_pulang' => $request->tgl_pulang,
            'total_hari' => $total_hari,
            'id_anggaran' => $request->id_anggaran,
            'estimasi_biaya' => $request->estimasi_biaya,
        ]);
        return redirect()->route('sppd.index')->with('success', 'SPPD berhasil diupdate');
    }

    public function destroy(SPPD $sppd)
    {
        $sppd->delete();
        return redirect()->route('sppd.index')->with('success', 'SPPD berhasil dihapus');
    }

    // Export to PDF with QR
    public function export($id)
    {
        $sppd = SPPD::with(['pegawai', 'anggaran'])->findOrFail($id);
        $qr = base64_encode(QrCode::format('png')->size(120)->generate('SPPD#'.$sppd->id_sppd));
        $pdf = Pdf::loadView('sppd.pdf', compact('sppd', 'qr'));
        return $pdf->stream('SPPD_'.$sppd->no_st.'.pdf');
    }

    // Workflow: submit for approval
    public function approval($id)
    {
        $sppd = SPPD::findOrFail($id);
        if ($sppd->status == 'Draft') {
            $sppd->status = 'Proses';
            $sppd->save();
        }
        return redirect()->route('sppd.index')->with('success', 'SPPD diajukan ke pimpinan.');
    }

    // Approve and deduct budget
    public function setuju($id)
    {
        $sppd = SPPD::findOrFail($id);
        if ($sppd->status == 'Proses') {
            $sppd->status = 'Setuju';
            $sppd->save();
            $pegawai = $sppd->pegawai;
            $anggaran = $sppd->anggaran;
            if ($pegawai) {
                $pegawai->total_dinas += 1;
                $pegawai->total_biaya_terserap += $sppd->estimasi_biaya;
                $pegawai->save();
            }
            if ($anggaran) {
                $anggaran->sisa_pagu -= $sppd->estimasi_biaya;
                $anggaran->save();
            }
        }
        return redirect()->route('sppd.index')->with('success', 'SPPD disetujui pimpinan.');
    }

    // Mark as completed
    public function selesai($id)
    {
        $sppd = SPPD::findOrFail($id);
        if ($sppd->status == 'Setuju') {
            $sppd->status = 'Selesai';
            $sppd->save();
        }
        return redirect()->route('sppd.index')->with('success', 'SPPD selesai.');
    }

    /**
     * Buku Kendali - show travel control card for a selected pegawai
     */
    public function kendali(Request $request)
    {
        $pegawaiList = Pegawai::all();
        $pegawai = null;
        $sppds = collect();
        if ($request->filled('pegawai_id')) {
            $pegawai = Pegawai::find($request->pegawai_id);
            if ($pegawai) {
                $sppds = SPPD::where('id_pegawai', $pegawai->id_idp)->orderBy('tgl_pergi')->get();
            }
        }
        return view('sppd.kendali', compact('pegawaiList', 'pegawai', 'sppds'));
    }
}
