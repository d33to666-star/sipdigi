<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class SPPD extends Model
{
    protected $table = 't_sppd';
    protected $primaryKey = 'id_sppd';
    protected $fillable = [
        'no_st', 'id_pegawai', 'maksud_tugas', 'tempat_tujuan', 'tgl_pergi', 'tgl_pulang', 'total_hari', 'id_anggaran', 'estimasi_biaya', 'status'
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id_idp');
    }

    public function anggaran()
    {
        return $this->belongsTo(Anggaran::class, 'id_anggaran', 'id_anggaran');
    }
}
