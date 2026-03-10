@extends('layouts.app')
@section('title', 'Form Pengajuan Andalalin - Siandalan')
@section('page_title', 'Buat Pengajuan Baru')

@section('styles')
<style>
    .step-indicator { display:flex; gap:0; margin-bottom:32px; }
    .step { flex:1; text-align:center; position:relative; }
    .step::after { content:''; position:absolute; top:16px; left:50%; right:-50%; height:2px; background:#e2e8f0; z-index:0; }
    .step:last-child::after { display:none; }
    .step-num {
        width:32px; height:32px; border-radius:50%; background:#e2e8f0;
        color:#94a3b8; font-weight:700; font-size:14px; margin:0 auto 8px;
        display:flex; align-items:center; justify-content:center; position:relative; z-index:1;
    }
    .step.active .step-num { background:var(--primary); color:#fff; }
    .step.done .step-num { background:#16a34a; color:#fff; }
    .step-label { font-size:12px; color:#94a3b8; font-weight:500; }
    .step.active .step-label { color:var(--primary); font-weight:600; }
    .step-section { display:none; }
    .step-section.active { display:block; }
    .section-title {
        font-size:16px; font-weight:700; color:var(--primary);
        margin-bottom:20px; padding-bottom:12px;
        border-bottom:2px solid #e2e8f0; display:flex; align-items:center; gap:8px;
    }
    .required { color:#ef4444; }
    .form-hint { font-size:12px; color:#94a3b8; margin-top:4px; }
    .cascade-loading { color:#94a3b8; font-size:13px; padding:8px; display:none; }
    .cascade-loading.show { display:block; }
    .bangkitan-info {
        background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
        border: 1px solid #86efac;
        border-radius: 10px;
        padding: 12px 16px;
        margin-top: 12px;
        font-size: 13px;
        color: #166534;
        display: none;
    }
    .bangkitan-info.show { display: flex; align-items: center; gap: 8px; }
    .bangkitan-info.warning {
        background: linear-gradient(135deg, #fff7ed, #fffbeb);
        border-color: #fdba74;
        color: #9a3412;
    }
    .bangkitan-info.danger {
        background: linear-gradient(135deg, #fef2f2, #fff1f2);
        border-color: #fca5a5;
        color: #991b1b;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Form Pengajuan Andalalin</h1>
    <p class="page-subtitle">Isi formulir berikut sesuai dengan data proyek/kegiatan Anda.</p>
</div>

{{-- Info Panel --}}
<div class="alert-custom alert-info-custom mb-4">
    <i class="bi bi-info-circle-fill"></i>
    <div>
        <strong>Informasi:</strong> Pengajuan Analisis Dampak Lalu Lintas (Andalalin) wajib dilakukan sesuai
        <strong>Permenhub PM 75 Tahun 2015</strong> untuk kegiatan yang berpotensi menimbulkan bangkitan/tarikan lalu lintas.
    </div>
</div>

{{-- Step Indicator --}}
<div class="step-indicator" id="stepIndicator">
    <div class="step active" id="step-ind-1"><div class="step-num">1</div><div class="step-label">Bangkitan & Kategori</div></div>
    <div class="step" id="step-ind-2"><div class="step-num">2</div><div class="step-label">Data Pemohon</div></div>
    <div class="step" id="step-ind-3"><div class="step-num">3</div><div class="step-label">Data Pengajuan</div></div>
    <div class="step" id="step-ind-4"><div class="step-num">4</div><div class="step-label">Konfirmasi</div></div>
</div>

<form method="POST" action="{{ route('pemohon.pengajuan.store') }}" id="formPengajuan">
    @csrf

    @if($errors->any())
    <div class="alert-custom alert-error-custom mb-4">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>
            <strong>Terdapat kesalahan:</strong><br>
            @foreach($errors->all() as $e) <small>• {{ $e }}</small><br> @endforeach
        </div>
    </div>
    @endif

    {{-- STEP 1: Bangkitan & Kategori --}}
    <div class="step-section active" id="section-1">
        <div class="bg-white rounded-3 border p-4 mb-4">
            <div class="section-title"><i class="bi bi-layers-fill"></i> Pilih Bangkitan & Kategori</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Bangkitan <span class="required">*</span></label>
                    <select name="bangkitan" id="selBangkitan" class="form-select @error('bangkitan') is-invalid @enderror" required>
                        <option value="">-- Pilih Bangkitan --</option>
                    </select>
                    @error('bangkitan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="bangkitan-info" id="bangkitanInfo">
                        <i class="bi bi-info-circle-fill"></i>
                        <span id="bangkitanInfoText"></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori <span class="required">*</span></label>
                    <select name="kategori_bangkitan" id="selKategori" class="form-select @error('kategori_bangkitan') is-invalid @enderror" required disabled>
                        <option value="">-- Pilih Bangkitan dahulu --</option>
                    </select>
                    @error('kategori_bangkitan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sub Kategori Level 1</label>
                    <select name="sub_kategori_1" id="selSub1" class="form-select" disabled>
                        <option value="">-- Pilih Kategori dahulu --</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sub Kategori Level 2</label>
                    <select name="sub_kategori_2" id="selSub2" class="form-select" disabled>
                        <option value="">-- Pilih Sub Kategori 1 dahulu --</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kapasitas / Jenis</label>
                    <select name="kapasitas_jenis" id="selKapJenis" class="form-select" disabled>
                        <option value="">-- Pilih Sub Kategori 2 dahulu --</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kapasitas Riil</label>
                    <input type="text" name="kapasitas_riil" id="inputKapRiil" class="form-control"
                        value="{{ old('kapasitas_riil') }}" placeholder="Masukkan nilai kapasitas riil" disabled>
                    <div class="form-hint" id="kapRiilHint">Isi nilai sesuai jenis kapasitas yang dipilih.</div>
                </div>
            </div>
            <div class="cascade-loading" id="cascadeLoading">
                <i class="bi bi-arrow-repeat spin"></i> Memuat data...
            </div>
        </div>
        <div class="d-flex justify-content-end">
            <button type="button" class="btn-primary-custom" onclick="nextStep(2)">
                Selanjutnya <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </div>

    {{-- STEP 2: Data Pemohon --}}
    <div class="step-section" id="section-2">
        <div class="bg-white rounded-3 border p-4 mb-4">
            <div class="section-title"><i class="bi bi-person-fill"></i> Data Pemohon</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap Pemohon <span class="required">*</span></label>
                    <input type="text" name="nama_pemohon" class="form-control @error('nama_pemohon') is-invalid @enderror"
                        value="{{ old('nama_pemohon', Auth::user()->name) }}" placeholder="Nama lengkap sesuai KTP" required>
                    @error('nama_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jabatan/Kedudukan</label>
                    <input type="text" name="jabatan_pemohon" class="form-control"
                        value="{{ old('jabatan_pemohon', Auth::user()->jabatan) }}" placeholder="Direktur / Pimpinan / dsb.">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nomor HP/WA <span class="required">*</span></label>
                    <input type="text" name="no_hp_pemohon" class="form-control @error('no_hp_pemohon') is-invalid @enderror"
                        value="{{ old('no_hp_pemohon', Auth::user()->no_hp) }}" placeholder="08xxxxxxxxxx" required>
                    @error('no_hp_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="required">*</span></label>
                    <input type="email" name="email_pemohon" class="form-control @error('email_pemohon') is-invalid @enderror"
                        value="{{ old('email_pemohon', Auth::user()->email) }}" required>
                    @error('email_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Perusahaan/Instansi</label>
                    <input type="text" name="nama_perusahaan" class="form-control"
                        value="{{ old('nama_perusahaan', Auth::user()->instansi) }}" placeholder="PT. / CV. / Instansi">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Alamat Pemohon <span class="required">*</span></label>
                    <textarea name="alamat_pemohon" class="form-control @error('alamat_pemohon') is-invalid @enderror"
                        rows="3" placeholder="Alamat lengkap sesuai KTP" required>{{ old('alamat_pemohon') }}</textarea>
                    @error('alamat_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between">
            <button type="button" class="btn-outline-custom" onclick="nextStep(1)">
                <i class="bi bi-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn-primary-custom" onclick="nextStep(3)">
                Selanjutnya <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </div>

    {{-- STEP 3: Data Pengajuan Andalalin --}}
    <div class="step-section" id="section-3">
        <div class="bg-white rounded-3 border p-4 mb-4">
            <div class="section-title"><i class="bi bi-building"></i> Data Pengajuan Andalalin</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">No. Surat Permohonan</label>
                    <input type="text" name="no_surat_permohonan" class="form-control @error('no_surat_permohonan') is-invalid @enderror"
                        value="{{ old('no_surat_permohonan') }}" placeholder="Nomor surat permohonan">
                    @error('no_surat_permohonan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tipe Kegiatan <span class="required">*</span></label>
                    <select name="tipe_kegiatan" class="form-select @error('tipe_kegiatan') is-invalid @enderror">
                        <option value="">-- Pilih --</option>
                        <option value="Pembangunan" {{ old('tipe_kegiatan') == 'Pembangunan' ? 'selected' : '' }}>Pembangunan</option>
                        <option value="Pengembangan" {{ old('tipe_kegiatan') == 'Pengembangan' ? 'selected' : '' }}>Pengembangan</option>
                    </select>
                    @error('tipe_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Proyek / Kegiatan <span class="required">*</span></label>
                    <input type="text" name="nama_proyek" class="form-control @error('nama_proyek') is-invalid @enderror"
                        value="{{ old('nama_proyek') }}" placeholder="Contoh: Pembangunan Mall XXX" required>
                    @error('nama_proyek')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Bangunan/Kegiatan <span class="required">*</span></label>
                    <select name="jenis_bangunan" class="form-select @error('jenis_bangunan') is-invalid @enderror" required onchange="toggleLainnya(this)">
                        <option value="">-- Pilih Jenis --</option>
                        @foreach(['Pusat Perbelanjaan','Apartemen / Perumahan','Perkantoran','Hotel','Rumah Sakit','Sekolah / Universitas','Industri / Gudang','Fasilitas Olahraga','Terminal / Stasiun','Lainnya'] as $j)
                        <option value="{{ $j }}" {{ old('jenis_bangunan') == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                    @error('jenis_bangunan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6" id="field_lainnya" style="display:none;">
                    <label class="form-label">Sebutkan Jenis Lainnya</label>
                    <input type="text" name="jenis_bangunan_lainnya" class="form-control" value="{{ old('jenis_bangunan_lainnya') }}" placeholder="Sebutkan jenis bangunan">
                </div>

                <div class="col-12"><div class="border-top pt-3 mt-2"><strong style="font-size:14px;color:#475569;">Lokasi Proyek</strong></div></div>

                <div class="col-md-4">
                    <label class="form-label">Provinsi</label>
                    <input type="text" class="form-control" value="Sulawesi Tengah" readonly style="background:#f8fafc;">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kabupaten/Kota</label>
                    <input type="text" name="kabupaten_kota" class="form-control" value="{{ old('kabupaten_kota', $kabupatenTerpilih ?? '') }}" placeholder="Kab/Kota" readonly style="background:#f8fafc;">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kecamatan</label>
                    <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan') }}" placeholder="Kecamatan">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kelurahan/Desa</label>
                    <input type="text" name="kelurahan" class="form-control" value="{{ old('kelurahan') }}" placeholder="Kelurahan/Desa">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Alamat/Lokasi Proyek <span class="required">*</span></label>
                    <textarea name="lokasi_proyek" class="form-control @error('lokasi_proyek') is-invalid @enderror"
                        rows="2" placeholder="Alamat lengkap lokasi proyek" required>{{ old('lokasi_proyek') }}</textarea>
                    @error('lokasi_proyek')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12"><div class="border-top pt-3 mt-2"><strong style="font-size:14px;color:#475569;">Data Teknis Bangunan</strong></div></div>
                <div class="col-md-4">
                    <label class="form-label">Luas Lahan (m²)</label>
                    <input type="number" name="luas_lahan" class="form-control" value="{{ old('luas_lahan') }}" placeholder="0" min="0" step="0.01">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Luas Lantai Dasar (m²)</label>
                    <input type="number" name="luas_lantai_dasar" class="form-control" value="{{ old('luas_lantai_dasar') }}" placeholder="0" min="0" step="0.01">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Total Luas Lantai (m²)</label>
                    <input type="number" name="total_luas_lantai" class="form-control" value="{{ old('total_luas_lantai') }}" placeholder="0" min="0" step="0.01">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah Lantai</label>
                    <input type="number" name="jumlah_lantai" class="form-control" value="{{ old('jumlah_lantai') }}" placeholder="0" min="1">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas') }}" placeholder="unit/kamar/kursi" min="0">
                    <div class="form-hint">Sesuaikan: unit, kamar, kursi, dll.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Parkir Mobil (slot)</label>
                    <input type="number" name="jumlah_parkir_mobil" class="form-control" value="{{ old('jumlah_parkir_mobil') }}" placeholder="0" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Parkir Motor (slot)</label>
                    <input type="number" name="jumlah_parkir_motor" class="form-control" value="{{ old('jumlah_parkir_motor') }}" placeholder="0" min="0">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Rencana Akses Masuk/Keluar</label>
                    <textarea name="rencana_akses_masuk" class="form-control" rows="2" placeholder="Deskripsi rencana akses">{{ old('rencana_akses_masuk') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tahun Rencana Operasi</label>
                    <input type="number" name="tahun_rencana_operasi" class="form-control" value="{{ old('tahun_rencana_operasi') }}" placeholder="{{ date('Y') + 2 }}" min="{{ date('Y') }}" max="2100">
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between">
            <button type="button" class="btn-outline-custom" onclick="nextStep(2)">
                <i class="bi bi-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn-primary-custom" onclick="nextStep(4)">
                Selanjutnya <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </div>

    {{-- STEP 4: Konfirmasi --}}
    <div class="step-section" id="section-4">
        <div class="bg-white rounded-3 border p-4 mb-4">
            <div class="section-title"><i class="bi bi-clipboard-check-fill"></i> Konfirmasi Pengajuan</div>
            <div class="alert-custom alert-warning-custom mb-4">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    Pastikan semua data sudah benar sebelum submit. Setelah disubmit, pengajuan akan diproses oleh petugas Dishub Sulteng.
                    Anda bisa memilih <strong>Simpan Draft</strong> untuk melengkapi data nanti bersama dengan upload dokumen.
                </div>
            </div>

            {{-- Ringkasan Bangkitan --}}
            <div class="mb-3">
                <h6 style="font-size:14px;font-weight:600;color:#475569;margin-bottom:12px;">Ringkasan Bangkitan & Kategori:</h6>
                <div style="background:#f8fafc;border-radius:10px;padding:16px;border:1px solid #e2e8f0;">
                    <div class="row g-2" id="summaryBangkitan" style="font-size:13px;color:#374151;">
                        <!-- filled by JS -->
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <h6 style="font-size:14px;font-weight:600;color:#475569;margin-bottom:12px;">Dokumen yang harus disiapkan:</h6>
                <div class="row g-2">
                    @php
                    $dokwajib = ['KTP Pemohon','NPWP','Akta Pendirian Perusahaan','Surat Permohonan','Izin Mendirikan Bangunan (IMB/PBG)','Gambar Site Plan','Gambar Denah Bangunan','Dokumen Studi Andalalin'];
                    @endphp
                    @foreach($dokwajib as $d)
                    <div class="col-md-6">
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#374151;">
                            <i class="bi bi-file-earmark-check" style="color:#16a34a;"></i> {{ $d }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="row g-2 mt-2">
                <div class="col-12">
                    <div style="background:#f8fafc;border-radius:10px;padding:16px;border:1px solid #e2e8f0;">
                        <p style="font-size:13px;color:#64748b;margin-bottom:6px;"><strong>Catatan:</strong></p>
                        <p style="font-size:13px;color:#64748b;">
                            • Jika memilih <strong>Simpan Draft</strong>, Anda dapat melengkapi dokumen dan submit kapan saja.<br>
                            • Jika memilih <strong>Submit Pengajuan</strong>, data akan langsung terkirim ke Dishub untuk diproses.<br>
                            • Upload dokumen bisa dilakukan setelah form disimpan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <button type="button" class="btn-outline-custom" onclick="nextStep(3)">
                <i class="bi bi-arrow-left"></i> Kembali
            </button>
            <div class="d-flex gap-2">
                <button type="submit" name="action" value="draft" class="btn-outline-custom" style="color:#d97706;border-color:#d97706;">
                    <i class="bi bi-save"></i> Simpan Draft
                </button>
                <button type="submit" name="action" value="submit" class="btn-primary-custom btn-success-custom">
                    <i class="bi bi-send-fill"></i> Submit Pengajuan
                </button>
            </div>
        </div>
    </div>

    <input type="hidden" name="action" id="formAction" value="draft">
</form>
@endsection

@section('scripts')
<script>
const totalSteps = 4;
let currentStep = 1;

@if($errors->has('nama_proyek') || $errors->has('jenis_bangunan') || $errors->has('lokasi_proyek'))
    currentStep = 3;
@elseif($errors->has('nama_pemohon') || $errors->has('no_hp_pemohon') || $errors->has('email_pemohon') || $errors->has('alamat_pemohon'))
    currentStep = 2;
@elseif($errors->has('bangkitan') || $errors->has('kategori_bangkitan'))
    currentStep = 1;
@endif

function updateStepUI(step) {
    for (let i = 1; i <= totalSteps; i++) {
        document.getElementById('section-' + i).classList.remove('active');
        const ind = document.getElementById('step-ind-' + i);
        ind.classList.remove('active', 'done');
        if (i < step) ind.classList.add('done');
        else if (i === step) ind.classList.add('active');
    }
    document.getElementById('section-' + step).classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function nextStep(step) {
    // Fill summary when going to step 4
    if (step === 4) fillSummary();
    currentStep = step;
    updateStepUI(step);
}

function toggleLainnya(select) {
    const el = document.getElementById('field_lainnya');
    el.style.display = select.value === 'Lainnya' ? 'block' : 'none';
}

// ============================================
// CASCADING DROPDOWN LOGIC
// ============================================
const API_BASE = '{{ url("pemohon/api/kategori-bangkitan") }}';
const selBangkitan = document.getElementById('selBangkitan');
const selKategori = document.getElementById('selKategori');
const selSub1 = document.getElementById('selSub1');
const selSub2 = document.getElementById('selSub2');
const selKapJenis = document.getElementById('selKapJenis');
const inputKapRiil = document.getElementById('inputKapRiil');
const bangkitanInfo = document.getElementById('bangkitanInfo');
const bangkitanInfoText = document.getElementById('bangkitanInfoText');

async function fetchChildren(parentId) {
    try {
        const res = await fetch(`${API_BASE}/${parentId}/children`);
        return await res.json();
    } catch (e) {
        console.error('Fetch error:', e);
        return [];
    }
}

async function fetchRoots() {
    try {
        const res = await fetch(`${API_BASE}/roots`);
        return await res.json();
    } catch (e) {
        console.error('Fetch error:', e);
        return [];
    }
}

function populateSelect(selectEl, items, placeholder, nameField = 'nama') {
    selectEl.innerHTML = `<option value="">${placeholder}</option>`;
    items.forEach(item => {
        const opt = document.createElement('option');
        opt.value = item[nameField];
        opt.textContent = item.nama;
        opt.dataset.id = item.id;
        opt.dataset.keterangan = item.keterangan || '';
        selectEl.appendChild(opt);
    });
    selectEl.disabled = items.length === 0;
}

function resetSelects(...selects) {
    selects.forEach(sel => {
        if (sel === inputKapRiil) {
            sel.value = '';
            sel.disabled = true;
        } else {
            sel.innerHTML = '<option value="">--</option>';
            sel.disabled = true;
        }
    });
}

// Load roots (bangkitan) on page load
(async function init() {
    const roots = await fetchRoots();
    populateSelect(selBangkitan, roots, '-- Pilih Bangkitan --');

    // Restore old values if validation error
    const oldBangkitan = '{{ old("bangkitan", "") }}';
    if (oldBangkitan) {
        for (const opt of selBangkitan.options) {
            if (opt.value === oldBangkitan) {
                opt.selected = true;
                await selBangkitan.dispatchEvent(new Event('change'));
                break;
            }
        }
    }
})();

selBangkitan.addEventListener('change', async function() {
    const selectedOpt = this.options[this.selectedIndex];
    resetSelects(selKategori, selSub1, selSub2, selKapJenis, inputKapRiil);

    if (!this.value) {
        bangkitanInfo.classList.remove('show');
        return;
    }

    const parentId = selectedOpt.dataset.id;
    const keterangan = selectedOpt.dataset.keterangan;

    // Show bangkitan info
    bangkitanInfo.classList.add('show');
    bangkitanInfo.className = 'bangkitan-info show';
    if (this.value.includes('Rendah')) {
        bangkitanInfo.classList.add('show');
        bangkitanInfoText.textContent = keterangan || 'Tidak wajib Andalalin';
    } else if (this.value.includes('Sedang')) {
        bangkitanInfo.classList.add('warning');
        bangkitanInfoText.textContent = keterangan || 'Wajib Andalalin';
    } else {
        bangkitanInfo.classList.add('danger');
        bangkitanInfoText.textContent = keterangan || 'Wajib Andalalin & EIA';
    }

    const children = await fetchChildren(parentId);
    populateSelect(selKategori, children, '-- Pilih Kategori --');
});

selKategori.addEventListener('change', async function() {
    const selectedOpt = this.options[this.selectedIndex];
    resetSelects(selSub1, selSub2, selKapJenis, inputKapRiil);
    if (!this.value) return;
    const children = await fetchChildren(selectedOpt.dataset.id);
    populateSelect(selSub1, children, '-- Pilih Sub Kategori 1 --');
});

selSub1.addEventListener('change', async function() {
    const selectedOpt = this.options[this.selectedIndex];
    resetSelects(selSub2, selKapJenis, inputKapRiil);
    if (!this.value) return;
    const children = await fetchChildren(selectedOpt.dataset.id);
    populateSelect(selSub2, children, '-- Pilih Sub Kategori 2 --');
});

selSub2.addEventListener('change', async function() {
    const selectedOpt = this.options[this.selectedIndex];
    resetSelects(selKapJenis, inputKapRiil);
    if (!this.value) return;
    const children = await fetchChildren(selectedOpt.dataset.id);
    populateSelect(selKapJenis, children, '-- Pilih Kapasitas/Jenis --');
});

selKapJenis.addEventListener('change', function() {
    if (this.value) {
        inputKapRiil.disabled = false;
        inputKapRiil.placeholder = 'Masukkan ' + this.value;
        document.getElementById('kapRiilHint').textContent = 'Masukkan nilai ' + this.value;
    } else {
        inputKapRiil.disabled = true;
        inputKapRiil.value = '';
    }
});

// ============================================
// SUMMARY
// ============================================
function fillSummary() {
    const container = document.getElementById('summaryBangkitan');
    const fields = [
        { label: 'Bangkitan', val: selBangkitan.value },
        { label: 'Kategori', val: selKategori.value },
        { label: 'Sub Kategori 1', val: selSub1.value },
        { label: 'Sub Kategori 2', val: selSub2.value },
        { label: 'Kapasitas/Jenis', val: selKapJenis.value },
        { label: 'Kapasitas Riil', val: inputKapRiil.value },
    ];

    container.innerHTML = fields
        .filter(f => f.val)
        .map(f => `<div class="col-md-6"><strong>${f.label}:</strong> ${f.val}</div>`)
        .join('');
}

// Init
updateStepUI(currentStep);

// Check initial jenis bangunan value
const jenisSel = document.querySelector('[name="jenis_bangunan"]');
if (jenisSel && jenisSel.value === 'Lainnya') {
    document.getElementById('field_lainnya').style.display = 'block';
}
</script>
@endsection
