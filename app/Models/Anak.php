<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Anak extends Model
{
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'nik',
        'usia',
        'jenis_kelamin',
        'pendidikan',
        'status_anak',
        'alasan_tidak_aktif',
        'foto_anak',
        'nama_ayah',
        'usia_ayah',
        'pekerjaan_ayah',
        'alamat_ayah',
        'nama_ibu',
        'usia_ibu',
        'pekerjaan_ibu',
        'alamat_ibu',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];





    protected $appends = [
        'tahap_pengangkatan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke COTA (Calon Orang Tua Asuh) jika ada
    public function calonOrangTuaAsuh()
    {
        return $this->belongsTo(\App\Models\CalonOrangTuaAsuh::class, 'cota_id');
    }

    public function getTahapPengangkatanAttribute()
    {
        if (strtolower($this->status_anak) !== 'proses pengangkatan') {
            return null;
        }
        $calon = $this->calonOrangTuaAsuh;
        if (!$calon) {
            return 'menunggu_verifikasi';
        }
        $status = strtolower($calon->status ?? '');
        return match($status) {
            'diproses' => 'proses_verifikasi',
            'diterima' => 'sidang',
            'ditolak' => 'menunggu_verifikasi',
            default => 'menunggu_verifikasi',
        };
    }

}
