<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Tugas & SPPD</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .qr { position: absolute; right: 40px; top: 40px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #000; padding: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PEMERINTAH KABUPATEN KAPUAS</h2>
        <h3>SURAT TUGAS & SPPD DIGITAL</h3>
    </div>
    <div class="qr">
        <img src="data:image/png;base64,{{ $qr }}" width="100">
        <div style="font-size:10px;text-align:center;">QR Validasi</div>
    </div>
    <table class="table">
        <tr><th>No ST</th><td>{{ $sppd->no_st }}</td></tr>
        <tr><th>Nama Pegawai</th><td>{{ $sppd->pegawai->nama ?? '-' }}</td></tr>
        <tr><th>Jabatan</th><td>{{ $sppd->pegawai->jabatan ?? '-' }}</td></tr>
        <tr><th>Maksud Tugas</th><td>{{ $sppd->maksud_tugas }}</td></tr>
        <tr><th>Tempat Tujuan</th><td>{{ $sppd->tempat_tujuan }}</td></tr>
        <tr><th>Tanggal Pergi</th><td>{{ $sppd->tgl_pergi }}</td></tr>
        <tr><th>Tanggal Pulang</th><td>{{ $sppd->tgl_pulang }}</td></tr>
        <tr><th>Total Hari</th><td>{{ $sppd->total_hari }}</td></tr>
        <tr><th>Anggaran</th><td>{{ $sppd->anggaran->nama_kegiatan ?? '-' }}</td></tr>
        <tr><th>Estimasi Biaya</th><td>Rp {{ number_format($sppd->estimasi_biaya,0,',','.') }}</td></tr>
        <tr><th>Status</th><td>{{ $sppd->status }}</td></tr>
    </table>
    <div style="margin-top:40px;">
        <b>Catatan:</b> Dokumen ini sah tanpa tanda tangan basah, validasi melalui QR Code.
    </div>
</body>
</html>
