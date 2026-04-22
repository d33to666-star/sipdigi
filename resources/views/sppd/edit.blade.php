@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit SPPD</h1>
    <form action="{{ route('sppd.update', $sppd->id_sppd) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="no_st" class="form-label">No ST</label>
            <input type="text" class="form-control" id="no_st" name="no_st" value="{{ $sppd->no_st }}" required>
        </div>
        <div class="mb-3">
            <label for="id_pegawai" class="form-label">Pegawai</label>
            <select class="form-control" id="id_pegawai" name="id_pegawai" required>
                @foreach($pegawai as $p)
                    <option value="{{ $p->id_idp }}" {{ $sppd->id_pegawai == $p->id_idp ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="maksud_tugas" class="form-label">Maksud Tugas</label>
            <textarea class="form-control" id="maksud_tugas" name="maksud_tugas" required>{{ $sppd->maksud_tugas }}</textarea>
        </div>
        <div class="mb-3">
            <label for="tempat_tujuan" class="form-label">Tempat Tujuan</label>
            <input type="text" class="form-control" id="tempat_tujuan" name="tempat_tujuan" value="{{ $sppd->tempat_tujuan }}" required>
        </div>
        <div class="mb-3">
            <label for="tgl_pergi" class="form-label">Tanggal Pergi</label>
            <input type="date" class="form-control" id="tgl_pergi" name="tgl_pergi" value="{{ $sppd->tgl_pergi }}" required>
        </div>
        <div class="mb-3">
            <label for="tgl_pulang" class="form-label">Tanggal Pulang</label>
            <input type="date" class="form-control" id="tgl_pulang" name="tgl_pulang" value="{{ $sppd->tgl_pulang }}" required>
        </div>
        <div class="mb-3">
            <label for="id_anggaran" class="form-label">Anggaran</label>
            <select class="form-control" id="id_anggaran" name="id_anggaran" required>
                @foreach($anggaran as $a)
                    <option value="{{ $a->id_anggaran }}" {{ $sppd->id_anggaran == $a->id_anggaran ? 'selected' : '' }}>{{ $a->nama_kegiatan }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="estimasi_biaya" class="form-label">Estimasi Biaya</label>
            <input type="number" class="form-control" id="estimasi_biaya" name="estimasi_biaya" value="{{ $sppd->estimasi_biaya }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('sppd.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
