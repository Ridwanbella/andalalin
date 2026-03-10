@extends('layouts.app')
@section('title', 'Daftar Pengajuan - Siandalan')
@section('page_title', 'Daftar Pengajuan Andalalin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Semua Pengajuan Andalalin</h1>
    <p class="page-subtitle">Kelola dan proses seluruh pengajuan dari pemohon.</p>
</div>

{{-- Filter --}}
<div class="bg-white rounded-3 border p-3 mb-4">
    <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="d-flex gap-3 align-items-end flex-wrap">
        <div style="flex:1;min-width:200px;">
            <label class="form-label">Cari</label>
            <input type="text" name="search" class="form-control" placeholder="No. registrasi / nama proyek / pemohon" value="{{ request('search') }}">
        </div>
        <div style="min-width:180px;">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach(['draft','diajukan','diverifikasi','dinilai','disetujui','ditolak','revisi'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom"><i class="bi bi-search"></i> Filter</button>
            <a href="{{ route('admin.pengajuan.index') }}" class="btn-outline-custom"><i class="bi bi-x"></i> Reset</a>
        </div>
    </form>
</div>

<div class="bg-white rounded-3 border">
    <div class="table-responsive">
        <table class="table-andalalin">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Registrasi</th>
                    <th>Pemohon</th>
                    <th>Nama Proyek</th>
                    <th>Jenis</th>
                    <th>Tanggal Diajukan</th>
                    <th>Dokumen</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuan as $item)
                <tr>
                    <td style="font-size:13px;color:#94a3b8;">{{ $pengajuan->firstItem() + $loop->index }}</td>
                    <td style="font-family:monospace;font-size:12px;background:#f8fafc;">
                        {{ $item->nomor_registrasi ?? '-' }}
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:14px;">{{ $item->nama_pemohon }}</div>
                        <div style="font-size:12px;color:#94a3b8;">{{ $item->no_hp_pemohon }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500;max-width:200px;">{{ $item->nama_proyek }}</div>
                        <div style="font-size:12px;color:#94a3b8;">{{ $item->kabupaten_kota }}</div>
                    </td>
                    <td style="font-size:12px;color:#475569;">{{ $item->jenis_bangunan }}</td>
                    <td style="font-size:13px;color:#64748b;">
                        {{ $item->tanggal_diajukan ? $item->tanggal_diajukan->format('d M Y') : '-' }}
                    </td>
                    <td style="text-align:center;">
                        @php $dCount = $item->dokumen->count(); @endphp
                        <span style="font-size:13px;background:{{ $dCount > 0 ? '#f0fdf4' : '#f1f5f9' }};color:{{ $dCount > 0 ? '#15803d' : '#94a3b8' }};padding:3px 8px;border-radius:20px;font-weight:600;">
                            {{ $dCount }} file
                        </span>
                    </td>
                    <td>{!! $item->status_badge !!}</td>
                    <td>
                        <a href="{{ route('admin.pengajuan.show', $item) }}" class="btn-outline-custom btn-sm-custom">
                            <i class="bi bi-eye"></i> Review
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-5" style="color:#94a3b8;">Tidak ada pengajuan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengajuan->hasPages())
    <div class="p-3 border-top">{{ $pengajuan->links() }}</div>
    @endif
</div>
@endsection
