<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Panti;

class PantiDocument extends Model
{
    protected $fillable = [
        'panti_id', 'nama_dokumen', 'file_path', 'status'
    ];

    public function panti()
    {
        return $this->belongsTo(Panti::class);
    }
}
