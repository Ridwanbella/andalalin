<?php

namespace App\Http\Controllers;

use App\Models\PengajuanAndalalin;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuan = PengajuanAndalalin::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total'      => $pengajuan->count(),
            'draft'      => $pengajuan->where('status', 'draft')->count(),
            'proses'     => $pengajuan->whereIn('status', ['diajukan', 'diverifikasi', 'dinilai'])->count(),
            'disetujui'  => $pengajuan->where('status', 'disetujui')->count(),
            'ditolak'    => $pengajuan->where('status', 'ditolak')->count(),
        ];

        return view('pemohon.dashboard', compact('pengajuan', 'stats'));
    }

    public function create()
    {
        $kabupatenTerpilih = session('lokasi_kabupaten_nama', '');
        return view('pemohon.pengajuan.create', compact('kabupatenTerpilih'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemohon'       => 'required|string|max:255',
            'jabatan_pemohon'    => 'nullable|string|max:255',
            'no_hp_pemohon'      => 'required|string|max:20',
            'email_pemohon'      => 'required|email|max:255',
            'alamat_pemohon'     => 'required|string',
            'nama_perusahaan'    => 'nullable|string|max:255',
            'bangkitan'          => 'required|string|max:255',
            'kategori_bangkitan' => 'required|string|max:255',
            'sub_kategori_1'     => 'nullable|string|max:255',
            'sub_kategori_2'     => 'nullable|string|max:255',
            'kapasitas_jenis'    => 'nullable|string|max:255',
            'kapasitas_riil'     => 'nullable|string|max:255',
            'no_surat_permohonan' => 'nullable|string|max:255',
            'tipe_kegiatan'      => 'nullable|in:Pembangunan,Pengembangan',
            'nama_proyek'        => 'required|string|max:255',
            'jenis_bangunan'     => 'required|string',
            'jenis_bangunan_lainnya' => 'nullable|string|max:255',
            'lokasi_proyek'      => 'required|string',
            'kelurahan'          => 'nullable|string|max:100',
            'kecamatan'          => 'nullable|string|max:100',
            'kabupaten_kota'     => 'nullable|string|max:100',
            'luas_lahan'         => 'nullable|numeric|min:0',
            'luas_lantai_dasar'  => 'nullable|numeric|min:0',
            'total_luas_lantai'  => 'nullable|numeric|min:0',
            'jumlah_lantai'      => 'nullable|integer|min:1',
            'kapasitas'          => 'nullable|integer|min:0',
            'jumlah_parkir_mobil'  => 'nullable|integer|min:0',
            'jumlah_parkir_motor'  => 'nullable|integer|min:0',
            'rencana_akses_masuk'  => 'nullable|string',
            'tahun_rencana_operasi' => 'nullable|integer|min:2020|max:2100',
            'action'             => 'required|in:draft,submit',
        ]);

        $status = $validated['action'] === 'submit' ? 'diajukan' : 'draft';

        $pengajuan = PengajuanAndalalin::create([
            ...$validated,
            'user_id'           => Auth::id(),
            'status'            => $status,
            'nomor_registrasi'  => $status === 'diajukan' ? PengajuanAndalalin::generateNomorRegistrasi() : null,
            'tanggal_diajukan'  => $status === 'diajukan' ? now() : null,
        ]);

        // Catat riwayat
        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => Auth::id(),
            'status_lama'  => null,
            'status_baru'  => $status,
            'keterangan'   => $status === 'diajukan' ? 'Pengajuan berhasil disubmit.' : 'Pengajuan disimpan sebagai draft.',
        ]);

        if ($status === 'diajukan') {
            return redirect()->route('pemohon.pengajuan.show', $pengajuan)->with('success', 'Pengajuan berhasil disubmit! Nomor registrasi: ' . $pengajuan->nomor_registrasi);
        }

        return redirect()->route('pemohon.pengajuan.upload', $pengajuan)->with('success', 'Draft disimpan. Silakan upload dokumen persyaratan.');
    }

    public function show(PengajuanAndalalin $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
        $pengajuan->load(['dokumen', 'penilaian.penilai', 'riwayatStatus.user']);
        return view('pemohon.pengajuan.show', compact('pengajuan'));
    }

    public function edit(PengajuanAndalalin $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id()) abort(403);
        if (!in_array($pengajuan->status, ['draft', 'revisi'])) {
            return redirect()->back()->with('error', 'Pengajuan yang sudah disubmit tidak dapat diedit.');
        }
        return view('pemohon.pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, PengajuanAndalalin $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id()) abort(403);
        if (!in_array($pengajuan->status, ['draft', 'revisi'])) {
            return redirect()->back()->with('error', 'Pengajuan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'nama_pemohon'       => 'required|string|max:255',
            'jabatan_pemohon'    => 'nullable|string|max:255',
            'no_hp_pemohon'      => 'required|string|max:20',
            'email_pemohon'      => 'required|email|max:255',
            'alamat_pemohon'     => 'required|string',
            'nama_perusahaan'    => 'nullable|string|max:255',
            'nama_proyek'        => 'required|string|max:255',
            'jenis_bangunan'     => 'required|string',
            'jenis_bangunan_lainnya' => 'nullable|string|max:255',
            'lokasi_proyek'      => 'required|string',
            'kelurahan'          => 'nullable|string|max:100',
            'kecamatan'          => 'nullable|string|max:100',
            'kabupaten_kota'     => 'nullable|string|max:100',
            'luas_lahan'         => 'nullable|numeric|min:0',
            'luas_lantai_dasar'  => 'nullable|numeric|min:0',
            'total_luas_lantai'  => 'nullable|numeric|min:0',
            'jumlah_lantai'      => 'nullable|integer|min:1',
            'kapasitas'          => 'nullable|integer|min:0',
            'jumlah_parkir_mobil'  => 'nullable|integer|min:0',
            'jumlah_parkir_motor'  => 'nullable|integer|min:0',
            'rencana_akses_masuk'  => 'nullable|string',
            'tahun_rencana_operasi' => 'nullable|integer|min:2020|max:2100',
            'action'             => 'required|in:draft,submit',
        ]);

        $statusLama = $pengajuan->status;
        $statusBaru = $validated['action'] === 'submit' ? 'diajukan' : 'draft';

        $pengajuan->update([
            ...$validated,
            'status' => $statusBaru,
            'nomor_registrasi' => $statusBaru === 'diajukan' && !$pengajuan->nomor_registrasi
                ? PengajuanAndalalin::generateNomorRegistrasi()
                : $pengajuan->nomor_registrasi,
            'tanggal_diajukan' => $statusBaru === 'diajukan' && !$pengajuan->tanggal_diajukan ? now() : $pengajuan->tanggal_diajukan,
        ]);

        if ($statusLama !== $statusBaru) {
            RiwayatStatus::create([
                'pengajuan_id' => $pengajuan->id,
                'user_id'      => Auth::id(),
                'status_lama'  => $statusLama,
                'status_baru'  => $statusBaru,
                'keterangan'   => 'Pengajuan diperbarui dan disubmit.',
            ]);
        }

        return redirect()->route('pemohon.pengajuan.show', $pengajuan)->with('success', 'Pengajuan berhasil diperbarui.');
    }

    public function destroy(PengajuanAndalalin $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id()) abort(403);
        if ($pengajuan->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya pengajuan berstatus draft yang bisa dihapus.');
        }
        $pengajuan->delete();
        return redirect()->route('pemohon.dashboard')->with('success', 'Draft pengajuan berhasil dihapus.');
    }

    public function submitDraft(PengajuanAndalalin $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id()) abort(403);
        if (!in_array($pengajuan->status, ['draft', 'revisi'])) {
            return redirect()->back()->with('error', 'Pengajuan tidak dapat disubmit.');
        }

        $pengajuan->update([
            'status'             => 'diajukan',
            'nomor_registrasi'   => $pengajuan->nomor_registrasi ?? PengajuanAndalalin::generateNomorRegistrasi(),
            'tanggal_diajukan'   => $pengajuan->tanggal_diajukan ?? now(),
        ]);

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => Auth::id(),
            'status_lama'  => 'draft',
            'status_baru'  => 'diajukan',
            'keterangan'   => 'Pengajuan disubmit oleh pemohon.',
        ]);

        return redirect()->route('pemohon.pengajuan.show', $pengajuan)->with('success', 'Pengajuan berhasil disubmit! Nomor: ' . $pengajuan->nomor_registrasi);
    }

    public function uploadForm(PengajuanAndalalin $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id()) abort(403);
        $dokumen = $pengajuan->dokumen;
        return view('pemohon.pengajuan.upload', compact('pengajuan', 'dokumen'));
    }
}
