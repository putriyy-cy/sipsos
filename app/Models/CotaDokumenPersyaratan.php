<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CotaDokumenPersyaratan extends Model
{
    use HasFactory;

    protected $fillable = [
        'cota_id',
        'nama_dokumen',
        'file_path',
        'jenis_berkas',
    ];

    public function cota()
    {
        return $this->belongsTo(Cota::class);
    }
}
