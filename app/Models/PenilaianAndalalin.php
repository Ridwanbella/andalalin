<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianAndalalin extends Model
{
    protected $table = 'penilaian_andalalin';

    protected $fillable = [
        'pengajuan_id',
        'penilai_id',
        'bangkitan_perjalanan',
        'tarikan_perjalanan',
        'volume_lalu_lintas',
        'kapasitas_jalan',
        'derajat_kejenuhan',
        'tingkat_pelayanan',
        'rekomendasi_teknis',
        'rekomendasi_mitigasi',
        'catatan_penilaian',
        'hasil',
        'alasan_keputusan',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(PengajuanAndalalin::class, 'pengajuan_id');
    }

    public function penilai()
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }
}
