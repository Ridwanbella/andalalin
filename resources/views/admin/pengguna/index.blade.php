@extends('layouts.app')
@section('title', 'Manajemen Pengguna - Siandalan')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="page-header">
    <h1 class="page-title">Manajemen Pengguna</h1>
    <p class="page-subtitle">Kelola akun dan role pengguna sistem Siandalan.</p>
</div>

<div class="bg-white rounded-3 border">
    <div class="p-4 border-bottom">
        <h5 style="font-size:15px;font-weight:700;color:#0f172a;margin:0;">Daftar Pengguna ({{ $users->total() }})</h5>
    </div>
    <div class="table-responsive">
        <table class="table-andalalin">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Instansi</th>
                    <th>Role</th>
                    <th>Terdaftar</th>
                    <th>Ubah Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="font-size:13px;color:#94a3b8;">{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0;">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:14px;">{{ $user->name }}</div>
                                <div style="font-size:12px;color:#94a3b8;">{{ $user->jabatan ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $user->email }}</td>
                    <td style="font-size:13px;">{{ $user->no_hp ?? '-' }}</td>
                    <td style="font-size:13px;max-width:150px;">{{ $user->instansi ?? '-' }}</td>
                    <td>
                        @php
                        $roleClass = match($user->role) { 'admin'=>'status-disetujui','penilai'=>'status-diverifikasi',default=>'status-diajukan' };
                        @endphp
                        <span class="badge {{ $roleClass }}">{{ ucfirst($user->role) }}</span>
                    </td>
                    <td style="font-size:13px;color:#64748b;">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        @if($user->id !== Auth::id())
                        <form method="POST" action="{{ route('admin.pengguna.role', $user) }}" class="d-inline">
                            @csrf
                            <select name="role" class="form-select form-select-sm d-inline" style="width:110px;" onchange="this.form.submit()">
                                @foreach(['admin','penilai','pemohon'] as $r)
                                <option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                                @endforeach
                            </select>
                        </form>
                        @else
                        <span style="font-size:12px;color:#94a3b8;">(Akun Anda)</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4" style="color:#94a3b8;">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-3 border-top">{{ $users->links() }}</div>
    @endif
</div>
@endsection
