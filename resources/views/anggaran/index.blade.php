@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Anggaran</h1>
    <a href="{{ route('anggaran.create') }}" class="btn btn-primary mb-3">Tambah Anggaran</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode Kegiatan</th>
                <th>Nama Kegiatan</th>
                <th>Pagu Awal</th>
                <th>Sisa Pagu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($anggaran as $a)
            <tr>
                <td>{{ $a->kode_kegiatan }}</td>
                <td>{{ $a->nama_kegiatan }}</td>
                <td>{{ $a->pagu_awal }}</td>
                <td>{{ $a->sisa_pagu }}</td>
                <td>
                    <a href="{{ route('anggaran.edit', $a->id_anggaran) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('anggaran.destroy', $a->id_anggaran) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
