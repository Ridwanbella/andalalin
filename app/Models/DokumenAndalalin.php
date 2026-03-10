<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenAndalalin extends Model
{
    protected $table = 'dokumen_andalalin';

    protected $fillable = [
        'pengajuan_id',
        'jenis_dokumen',
        'nama_dokumen_lainnya',
        'nama_file_asli',
        'path_file',
        'ukuran_file',
        'mime_type',
        'status_verifikasi',
        'catatan_verifikasi',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(PengajuanAndalalin::class, 'pengajuan_id');
    }

    public function getUkuranFileFormattedAttribute(): string
    {
        if (!$this->ukuran_file) return '-';
        $bytes = $this->ukuran_file;
        if ($bytes < 1024) return $bytes . ' B';
        elseif ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        else return round($bytes / 1048576, 1) . ' MB';
    }
}
