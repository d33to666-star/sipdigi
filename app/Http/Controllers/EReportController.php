<?php

namespace App\Http\Controllers;

use App\Models\Models\EReport;
use Illuminate\Http\Request;

class EReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ereport = \App\Models\Models\EReport::with('sppd.pegawai')->latest()->get();
        return view('e-report.index', compact('ereport'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sppd = \App\Models\Models\SPPD::with('pegawai')->where('status', 'Setuju')->get();
        return view('e-report.create', compact('sppd'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_sppd' => 'required',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
        $fileName = time().'_'.$request->file('file')->getClientOriginalName();
        $request->file('file')->move(public_path('uploads'), $fileName);
        \App\Models\Models\EReport::create([
            'id_sppd' => $request->id_sppd,
            'file' => $fileName,
        ]);
        return redirect()->route('e-report.index')->with('success', 'Bukti tugas berhasil diupload');
    }

    /**
     * Display the specified resource.
     */
    public function show(EReport $eReport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EReport $eReport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EReport $eReport)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EReport $eReport)
    {
        //
    }
}
