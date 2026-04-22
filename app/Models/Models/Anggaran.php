<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class Anggaran extends Model
{
    protected $table = 'm_anggaran';
    protected $primaryKey = 'id_anggaran';
    protected $fillable = [
        'kode_kegiatan', 'nama_kegiatan', 'pagu_awal', 'sisa_pagu'
    ];
}
