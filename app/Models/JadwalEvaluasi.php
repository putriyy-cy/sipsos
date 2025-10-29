<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalEvaluasi extends Model
{
    protected $fillable = [
        'panti_id',
        'nama_tim',
        'file_tim',
        'nama_evaluator',
        'nip',
        'bidang',
        'tanggal_evaluasi',
        'jam_evaluasi',
        'deskripsi_kegiatan',
        'status'
    ];

    protected $casts = [
        'tanggal_evaluasi' => 'date',
        'jam_evaluasi' => 'datetime:H:i',
    ];
}
