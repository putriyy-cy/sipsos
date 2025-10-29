<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenVerifikasi extends Model
{
    protected $fillable = [
        'pengajuan_bansos_id',
        'dokumen_id',
        'nama_dokumen',
        'status_verifikasi',
        'catatan',
    ];

    public function pengajuanBansos()
    {
        return $this->belongsTo(PengajuanBansos::class, 'pengajuan_bansos_id');
    }
}
