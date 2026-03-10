<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanAndalalin extends Model
{
    protected $table = 'pengajuan_andalalin';

    protected $fillable = [
        'nomor_registrasi',
        'user_id',
        'nama_pemohon',
        'jabatan_pemohon',
        'no_hp_pemohon',
        'email_pemohon',
        'alamat_pemohon',
        'nama_perusahaan',
        'bangkitan',
        'kategori_bangkitan',
        'sub_kategori_1',
        'sub_kategori_2',
        'kapasitas_jenis',
        'kapasitas_riil',
        'no_surat_permohonan',
        'tipe_kegiatan',
        'nama_proyek',
        'jenis_bangunan',
        'jenis_bangunan_lainnya',
        'lokasi_proyek',
        'kelurahan',
        'kecamatan',
        'kabupaten_kota',
        'luas_lahan',
        'luas_lantai_dasar',
        'total_luas_lantai',
        'jumlah_lantai',
        'kapasitas',
        'jumlah_parkir_mobil',
        'jumlah_parkir_motor',
        'rencana_akses_masuk',
        'tahun_rencana_operasi',
        'status',
        'catatan_admin',
        'alasan_penolakan',
        'tanggal_diajukan',
        'tanggal_diverifikasi',
        'tanggal_keputusan',
        'diverifikasi_oleh',
        'dinilai_oleh',
    ];

    protected $casts = [
        'tanggal_diajukan' => 'datetime',
        'tanggal_diverifikasi' => 'datetime',
        'tanggal_keputusan' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenAndalalin::class, 'pengajuan_id');
    }

    public function penilaian()
    {
        return $this->hasOne(PenilaianAndalalin::class, 'pengajuan_id');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class, 'pengajuan_id')->orderBy('created_at', 'asc');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function penilai()
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }

    public static function generateNomorRegistrasi(): string
    {
        $tahun = date('Y');
        $bulan = date('m');
        $count = self::whereYear('created_at', $tahun)->count() + 1;
        return sprintf('AND-%s%s-%04d', $tahun, $bulan, $count);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'draft'       => '<span class="badge status-draft">Draft</span>',
            'diajukan'    => '<span class="badge status-diajukan">Diajukan</span>',
            'diverifikasi' => '<span class="badge status-diverifikasi">Diverifikasi</span>',
            'dinilai'     => '<span class="badge status-dinilai">Sedang Dinilai</span>',
            'disetujui'   => '<span class="badge status-disetujui">Disetujui</span>',
            'ditolak'     => '<span class="badge status-ditolak">Ditolak</span>',
            'revisi'      => '<span class="badge status-revisi">Perlu Revisi</span>',
            default       => '<span class="badge">-</span>',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'       => 'Draft',
            'diajukan'    => 'Diajukan',
            'diverifikasi' => 'Diverifikasi',
            'dinilai'     => 'Sedang Dinilai',
            'disetujui'   => 'Disetujui',
            'ditolak'     => 'Ditolak',
            'revisi'      => 'Perlu Revisi',
            default       => '-',
        };
    }
}
