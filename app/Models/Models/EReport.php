<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;

class EReport extends Model
{
    protected $table = 'e_reports';
    protected $fillable = ['id_sppd', 'file'];

    public function sppd()
    {
        return $this->belongsTo(SPPD::class, 'id_sppd', 'id_sppd');
    }
}
