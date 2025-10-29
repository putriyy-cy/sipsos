<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilePencairan extends Model
{
    protected $fillable = [
        'pengajuan_bansos_id',
        'nama_file',
        'file_path',
        'jenis_file',
        'keterangan',
    ];

    public function pengajuanBansos()
    {
        return $this->belongsTo(PengajuanBansos::class, 'pengajuan_bansos_id');
    }
}
