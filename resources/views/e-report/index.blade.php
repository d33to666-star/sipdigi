@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar E-Report</h1>
    <a href="{{ route('ereport.create') }}" class="btn btn-primary mb-3">Upload Bukti</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No ST</th>
                <th>Pegawai</th>
                <th>File</th>
                <th>Tanggal Upload</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ereport as $e)
            <tr>
                <td>{{ $e->sppd->no_st ?? '-' }}</td>
                <td>{{ $e->sppd->pegawai->nama ?? '-' }}</td>
                <td><a href="{{ asset('uploads/' . $e->file) }}" target="_blank">Lihat File</a></td>
                <td>{{ $e->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
