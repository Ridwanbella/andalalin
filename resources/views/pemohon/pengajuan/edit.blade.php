@extends('layouts.app')
@section('title', 'Edit Pengajuan - Siandalan')
@section('page_title', 'Edit Pengajuan')

@section('styles')
<style>
    .form-label { font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .required { color: #ef4444; }
</style>
@endsection

@section('content')
<div class="mb-4">
    <a href="{{ route('pemohon.pengajuan.show', $pengajuan) }}" style="font-size:13px;color:#64748b;text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    <h1 class="page-title mt-1">Edit Pengajuan</h1>
    <p class="page-subtitle">{{ $pengajuan->nama_proyek }}</p>
</div>

<form method="POST" action="{{ route('pemohon.pengajuan.update', $pengajuan) }}">
    @csrf @method('PUT')

    @if($errors->any())
    <div class="alert-custom alert-error-custom mb-4">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>@foreach($errors->all() as $e)<small>• {{ $e }}</small><br>@endforeach</div>
    </div>
    @endif

    {{-- Data Pemohon --}}
    <div class="bg-white rounded-3 border p-4 mb-4">
        <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:20px;"><i class="bi bi-person-fill me-2"></i>Data Pemohon</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap Pemohon <span class="required">*</span></label>
                <input type="text" name="nama_pemohon" class="form-control @error('nama_pemohon') is-invalid @enderror"
                    value="{{ old('nama_pemohon', $pengajuan->nama_pemohon) }}" required>
                @error('nama_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Jabatan/Kedudukan</label>
                <input type="text" name="jabatan_pemohon" class="form-control" value="{{ old('jabatan_pemohon', $pengajuan->jabatan_pemohon) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Nomor HP/WA <span class="required">*</span></label>
                <input type="text" name="no_hp_pemohon" class="form-control @error('no_hp_pemohon') is-invalid @enderror"
                    value="{{ old('no_hp_pemohon', $pengajuan->no_hp_pemohon) }}" required>
                @error('no_hp_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Email <span class="required">*</span></label>
                <input type="email" name="email_pemohon" class="form-control @error('email_pemohon') is-invalid @enderror"
                    value="{{ old('email_pemohon', $pengajuan->email_pemohon) }}" required>
                @error('email_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Perusahaan/Instansi</label>
                <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan', $pengajuan->nama_perusahaan) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Alamat Pemohon <span class="required">*</span></label>
                <textarea name="alamat_pemohon" class="form-control @error('alamat_pemohon') is-invalid @enderror" rows="3" required>{{ old('alamat_pemohon', $pengajuan->alamat_pemohon) }}</textarea>
                @error('alamat_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    {{-- Data Proyek --}}
    <div class="bg-white rounded-3 border p-4 mb-4">
        <h5 style="font-size:15px;font-weight:700;color:var(--primary);margin-bottom:20px;"><i class="bi bi-building me-2"></i>Data Proyek</h5>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Nama Proyek <span class="required">*</span></label>
                <input type="text" name="nama_proyek" class="form-control @error('nama_proyek') is-invalid @enderror"
                    value="{{ old('nama_proyek', $pengajuan->nama_proyek) }}" required>
                @error('nama_proyek')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Jenis Bangunan <span class="required">*</span></label>
                <select name="jenis_bangunan" class="form-select" required>
                    @foreach(['Pusat Perbelanjaan','Apartemen / Perumahan','Perkantoran','Hotel','Rumah Sakit','Sekolah / Universitas','Industri / Gudang','Fasilitas Olahraga','Terminal / Stasiun','Lainnya'] as $j)
                    <option value="{{ $j }}" {{ old('jenis_bangunan', $pengajuan->jenis_bangunan) == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Jika Lainnya</label>
                <input type="text" name="jenis_bangunan_lainnya" class="form-control" value="{{ old('jenis_bangunan_lainnya', $pengajuan->jenis_bangunan_lainnya) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Lokasi Proyek <span class="required">*</span></label>
                <textarea name="lokasi_proyek" class="form-control @error('lokasi_proyek') is-invalid @enderror" rows="2" required>{{ old('lokasi_proyek', $pengajuan->lokasi_proyek) }}</textarea>
                @error('lokasi_proyek')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4"><label class="form-label">Kelurahan</label><input type="text" name="kelurahan" class="form-control" value="{{ old('kelurahan', $pengajuan->kelurahan) }}"></div>
            <div class="col-md-4"><label class="form-label">Kecamatan</label><input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan', $pengajuan->kecamatan) }}"></div>
            <div class="col-md-4"><label class="form-label">Kab/Kota</label><input type="text" name="kabupaten_kota" class="form-control" value="{{ old('kabupaten_kota', $pengajuan->kabupaten_kota) }}"></div>
            <div class="col-md-4"><label class="form-label">Luas Lahan (m²)</label><input type="number" name="luas_lahan" class="form-control" value="{{ old('luas_lahan', $pengajuan->luas_lahan) }}" step="0.01" min="0"></div>
            <div class="col-md-4"><label class="form-label">Luas Lantai Dasar (m²)</label><input type="number" name="luas_lantai_dasar" class="form-control" value="{{ old('luas_lantai_dasar', $pengajuan->luas_lantai_dasar) }}" step="0.01" min="0"></div>
            <div class="col-md-4"><label class="form-label">Total Luas Lantai (m²)</label><input type="number" name="total_luas_lantai" class="form-control" value="{{ old('total_luas_lantai', $pengajuan->total_luas_lantai) }}" step="0.01" min="0"></div>
            <div class="col-md-3"><label class="form-label">Jumlah Lantai</label><input type="number" name="jumlah_lantai" class="form-control" value="{{ old('jumlah_lantai', $pengajuan->jumlah_lantai) }}" min="1"></div>
            <div class="col-md-3"><label class="form-label">Kapasitas</label><input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', $pengajuan->kapasitas) }}" min="0"></div>
            <div class="col-md-3"><label class="form-label">Parkir Mobil (slot)</label><input type="number" name="jumlah_parkir_mobil" class="form-control" value="{{ old('jumlah_parkir_mobil', $pengajuan->jumlah_parkir_mobil) }}" min="0"></div>
            <div class="col-md-3"><label class="form-label">Parkir Motor (slot)</label><input type="number" name="jumlah_parkir_motor" class="form-control" value="{{ old('jumlah_parkir_motor', $pengajuan->jumlah_parkir_motor) }}" min="0"></div>
            <div class="col-md-6"><label class="form-label">Rencana Akses</label><textarea name="rencana_akses_masuk" class="form-control" rows="2">{{ old('rencana_akses_masuk', $pengajuan->rencana_akses_masuk) }}</textarea></div>
            <div class="col-md-6"><label class="form-label">Tahun Rencana Operasi</label><input type="number" name="tahun_rencana_operasi" class="form-control" value="{{ old('tahun_rencana_operasi', $pengajuan->tahun_rencana_operasi) }}" min="{{ date('Y') }}" max="2100"></div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('pemohon.pengajuan.show', $pengajuan) }}" class="btn-outline-custom">Batal</a>
        <div class="d-flex gap-2">
            <button type="submit" name="action" value="draft" class="btn-outline-custom" style="color:#d97706;border-color:#d97706;">
                <i class="bi bi-save"></i> Simpan Draft
            </button>
            <button type="submit" name="action" value="submit" class="btn-primary-custom btn-success-custom">
                <i class="bi bi-send-fill"></i> Simpan & Submit
            </button>
        </div>
    </div>
</form>
@endsection
