@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Upload Bukti Tugas / Nota</h1>
    <form action="{{ route('ereport.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="id_sppd" class="form-label">Pilih SPPD</label>
            <select class="form-control" id="id_sppd" name="id_sppd" required>
                <option value="">-- Pilih SPPD --</option>
                @foreach($sppd as $s)
                    <option value="{{ $s->id_sppd }}">{{ $s->no_st }} - {{ $s->pegawai->nama ?? '-' }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="file" class="form-label">Upload Bukti (foto/nota/pdf)</label>
            <input type="file" class="form-control" id="file" name="file" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>
@endsection
