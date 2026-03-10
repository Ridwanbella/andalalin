<?php

namespace App\Http\Controllers;

use App\Models\DokumenAndalalin;
use App\Models\PengajuanAndalalin;
use App\Models\PenilaianAndalalin;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total'       => PengajuanAndalalin::count(),
            'diajukan'    => PengajuanAndalalin::where('status', 'diajukan')->count(),
            'diverifikasi'  => PengajuanAndalalin::where('status', 'diverifikasi')->count(),
            'dinilai'     => PengajuanAndalalin::where('status', 'dinilai')->count(),
            'disetujui'   => PengajuanAndalalin::where('status', 'disetujui')->count(),
            'ditolak'     => PengajuanAndalalin::where('status', 'ditolak')->count(),
            'revisi'      => PengajuanAndalalin::where('status', 'revisi')->count(),
            'pemohon'     => User::where('role', 'pemohon')->count(),
        ];

        $terbaru = PengajuanAndalalin::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'terbaru'));
    }

    public function pengajuanIndex(Request $request)
    {
        $query = PengajuanAndalalin::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nomor_registrasi', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_proyek', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_pemohon', 'like', '%' . $request->search . '%');
            });
        }

        $pengajuan = $query->paginate(15)->withQueryString();

        return view('admin.pengajuan.index', compact('pengajuan'));
    }

    public function pengajuanShow(PengajuanAndalalin $pengajuan)
    {
        $pengajuan->load(['user', 'dokumen', 'penilaian.penilai', 'riwayatStatus.user', 'verifikator']);
        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function verifikasi(Request $request, PengajuanAndalalin $pengajuan)
    {
        if ($pengajuan->status !== 'diajukan') {
            return redirect()->back()->with('error', 'Status pengajuan tidak valid untuk diverifikasi.');
        }

        $request->validate([
            'aksi' => 'required|in:terima,revisi',
            'catatan' => 'nullable|string',
        ]);

        $statusBaru = $request->aksi === 'terima' ? 'diverifikasi' : 'revisi';

        $pengajuan->update([
            'status'              => $statusBaru,
            'catatan_admin'       => $request->catatan,
            'diverifikasi_oleh'   => Auth::id(),
            'tanggal_diverifikasi' => now(),
        ]);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => Auth::id(),
            'status_lama'  => 'diajukan',
            'status_baru'  => $statusBaru,
            'keterangan'   => $request->catatan ?? ($statusBaru === 'diverifikasi' ? 'Dokumen terverifikasi.' : 'Diminta revisi.'),
        ]);

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan berhasil diperbarui statusnya.');
    }

    public function penilaianForm(PengajuanAndalalin $pengajuan)
    {
        if (!in_array($pengajuan->status, ['diverifikasi', 'dinilai'])) {
            return redirect()->back()->with('error', 'Pengajuan belum siap untuk dinilai.');
        }
        $penilaian = $pengajuan->penilaian;
        return view('admin.pengajuan.penilaian', compact('pengajuan', 'penilaian'));
    }

    public function penilaianStore(Request $request, PengajuanAndalalin $pengajuan)
    {
        $request->validate([
            'bangkitan_perjalanan'    => 'nullable|numeric|min:0',
            'tarikan_perjalanan'      => 'nullable|numeric|min:0',
            'volume_lalu_lintas'      => 'nullable|numeric|min:0',
            'kapasitas_jalan'         => 'nullable|numeric|min:0',
            'derajat_kejenuhan'       => 'nullable|numeric|min:0|max:9.999',
            'tingkat_pelayanan'       => 'nullable|in:A,B,C,D,E,F',
            'rekomendasi_teknis'      => 'nullable|string',
            'rekomendasi_mitigasi'    => 'nullable|string',
            'catatan_penilaian'       => 'nullable|string',
            'hasil'                   => 'required|in:disetujui,ditolak,revisi',
            'alasan_keputusan'        => 'required|string',
        ]);

        PenilaianAndalalin::updateOrCreate(
            ['pengajuan_id' => $pengajuan->id],
            [...$request->except('_token'), 'penilai_id' => Auth::id()]
        );

        $statusLama = $pengajuan->status;
        $statusBaru = $request->hasil;

        $pengajuan->update([
            'status'              => $statusBaru,
            'dinilai_oleh'        => Auth::id(),
            'tanggal_keputusan'   => now(),
            'alasan_penolakan'    => $request->hasil === 'ditolak' ? $request->alasan_keputusan : null,
        ]);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => Auth::id(),
            'status_lama'  => $statusLama,
            'status_baru'  => $statusBaru,
            'keterangan'   => $request->alasan_keputusan,
        ]);

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('success', 'Penilaian berhasil disimpan. Status pengajuan: ' . $statusBaru);
    }

    // Verifikasi dokumen satu per satu
    public function verifikasiDokumen(Request $request, DokumenAndalalin $dokumen)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:valid,tidak_valid',
            'catatan_verifikasi' => 'nullable|string',
        ]);

        $dokumen->update([
            'status_verifikasi'  => $request->status_verifikasi,
            'catatan_verifikasi' => $request->catatan_verifikasi,
        ]);

        return redirect()->back()->with('success', 'Status dokumen diperbarui.');
    }

    // Manajemen pengguna
    public function penggunaDaftar()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.pengguna.index', compact('users'));
    }

    public function penggunaUpdateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,pemohon,penilai']);
        $user->update(['role' => $request->role]);
        return redirect()->back()->with('success', 'Role pengguna diperbarui.');
    }
}
