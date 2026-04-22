@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar SPPD</h1>
    <a href="{{ route('sppd.create') }}" class="btn btn-primary mb-3">Tambah SPPD</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No ST</th>
                <th>Pegawai</th>
                <th>Maksud Tugas</th>
                <th>Tempat Tujuan</th>
                <th>Tgl Pergi</th>
                <th>Tgl Pulang</th>
                <th>Total Hari</th>
                <th>Anggaran</th>
                <th>Estimasi Biaya</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sppd as $s)
            <tr>
                <td>{{ $s->no_st }}</td>
                <td>{{ $s->pegawai->nama ?? '-' }}</td>
                <td>{{ $s->maksud_tugas }}</td>
                <td>{{ $s->tempat_tujuan }}</td>
                <td>{{ $s->tgl_pergi }}</td>
                <td>{{ $s->tgl_pulang }}</td>
                <td>{{ $s->total_hari }}</td>
                <td>{{ $s->anggaran->nama_kegiatan ?? '-' }}</td>
                <td>{{ $s->estimasi_biaya }}</td>
                <td>{{ $s->status }}</td>
                <td>
                    <a href="{{ route('sppd.edit', $s->id_sppd) }}" class="btn btn-warning btn-sm">Edit</a>
                    <a href="{{ route('sppd.export', $s->id_sppd) }}" class="btn btn-secondary btn-sm" target="_blank">Export PDF</a>
                    <form action="{{ route('sppd.destroy', $s->id_sppd) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                    @if($s->status == 'Draft')
                        <form action="{{ route('sppd.approval', $s->id_sppd) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Ajukan</button>
                        </form>
                    @elseif($s->status == 'Proses')
                        <form action="{{ route('sppd.setuju', $s->id_sppd) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                        </form>
                    @elseif($s->status == 'Setuju')
                        <form action="{{ route('sppd.selesai', $s->id_sppd) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button type="submit" class="btn btn-info btn-sm">Selesai</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
