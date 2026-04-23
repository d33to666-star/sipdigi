@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white p-6 rounded shadow mb-4">
        <form method="get" action="{{ route('sppd.kendali') }}" class="flex items-center space-x-3">
            <label class="font-medium">Pilih Pegawai</label>
            <select name="pegawai_id" class="border rounded px-3 py-2">
                <option value="">-- pilih --</option>
                @foreach($pegawaiList as $p)
                    <option value="{{ $p->id_idp }}" @if(isset($pegawai) && $pegawai->id_idp == $p->id_idp) selected @endif>{{ $p->nama }} ({{ $p->nip }})</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Tampilkan</button>
            <button type="button" onclick="window.print()" class="ml-2 bg-gray-600 text-white px-4 py-2 rounded">Print</button>
        </form>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <div class="text-center mb-4">
            <h2 class="font-bold text-lg">KARTU KENDALI PERJALANAN DINAS</h2>
            <p class="text-sm">Periode: {{ now()->year }}</p>
        </div>

        <div class="mb-6">
            <table class="w-full text-sm">
                <tr>
                    <td class="w-1/4"><strong>Nama</strong></td>
                    <td class="w-3/4">: {{ $pegawai->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>NIP</strong></td>
                    <td>: {{ $pegawai->nip ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Pangkat/Golongan</strong></td>
                    <td>: {{ $pegawai->golongan ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Jabatan</strong></td>
                    <td>: {{ $pegawai->jabatan ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Instansi</strong></td>
                    <td>: {{ config('app.name') }}</td>
                </tr>
            </table>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full table-auto border-collapse border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-2 py-1">NO</th>
                        <th class="border px-2 py-1">TANGGAL/NO. SPPD</th>
                        <th class="border px-2 py-1">MAKSUD PERJALANAN DINAS</th>
                        <th class="border px-2 py-1">TUJUAN</th>
                        <th class="border px-2 py-1">LAMA (HARI)</th>
                        <th class="border px-2 py-1">BIAYA (RP)</th>
                        <th class="border px-2 py-1">BEBAN</th>
                        <th class="border px-2 py-1">SPJ</th>
                        <th class="border px-2 py-1">KET</th>
                    </tr>
                </thead>
                <tbody>
                    @if($sppds->isEmpty())
                        @for($i=0;$i<20;$i++)
                            <tr>
                                <td class="border px-2 py-1">{{ $i+1 }}</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                            </tr>
                        @endfor
                    @else
                        @foreach($sppds as $idx => $s)
                            <tr>
                                <td class="border px-2 py-1">{{ $idx+1 }}</td>
                                <td class="border px-2 py-1">{{ $s->tgl_pergi }} / {{ $s->no_st }}</td>
                                <td class="border px-2 py-1">{{ $s->maksud_tugas }}</td>
                                <td class="border px-2 py-1">{{ $s->tempat_tujuan }}</td>
                                <td class="border px-2 py-1">{{ $s->total_hari }}</td>
                                <td class="border px-2 py-1">{{ number_format($s->estimasi_biaya,0,',','.') }}</td>
                                <td class="border px-2 py-1">{{ $s->anggaran?->nama_kegiatan ?? '-' }}</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                                <td class="border px-2 py-1">&nbsp;</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
