@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Anggaran</h1>
    <form action="{{ route('anggaran.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="kode_kegiatan" class="form-label">Kode Kegiatan</label>
            <input type="text" class="form-control" id="kode_kegiatan" name="kode_kegiatan" required>
        </div>
        <div class="mb-3">
            <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
            <textarea class="form-control" id="nama_kegiatan" name="nama_kegiatan" required></textarea>
        </div>
        <div class="mb-3">
            <label for="pagu_awal" class="form-label">Pagu Awal</label>
            <input type="number" class="form-control" id="pagu_awal" name="pagu_awal" required>
        </div>
        <div class="mb-3">
            <label for="sisa_pagu" class="form-label">Sisa Pagu</label>
            <input type="number" class="form-control" id="sisa_pagu" name="sisa_pagu" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('anggaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
