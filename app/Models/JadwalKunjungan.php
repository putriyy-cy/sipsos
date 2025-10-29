<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKunjungan extends Model
{
    protected $table = 'jadwal_kunjungans';
    protected $fillable = [
        'panti_id',
        'tanggal_kunjungan',
        'keterangan',
        'created_by',
    ];

    public function panti()
    {
        return $this->belongsTo(Panti::class, 'panti_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
