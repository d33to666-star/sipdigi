<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'm_pegawai';
    protected $primaryKey = 'id_idp';
    protected $fillable = [
        'nip', 'nama', 'jabatan', 'golongan', 'total_dinas', 'total_biaya_terserap'
    ];
}
