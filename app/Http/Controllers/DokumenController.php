<?php

namespace App\Http\Controllers;

use App\Models\DokumenAndalalin;
use App\Models\PengajuanAndalalin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function store(Request $request, PengajuanAndalalin $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id()) abort(403);

        $request->validate([
            'jenis_dokumen'  => 'required|string',
            'nama_dokumen_lainnya' => 'nullable|string|max:255',
            'file'           => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // max 10MB
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $path = $file->storeAs('dokumen/' . $pengajuan->id, $filename, 'public');

        DokumenAndalalin::create([
            'pengajuan_id'         => $pengajuan->id,
            'jenis_dokumen'        => $request->jenis_dokumen,
            'nama_dokumen_lainnya' => $request->nama_dokumen_lainnya,
            'nama_file_asli'       => $file->getClientOriginalName(),
            'path_file'            => $path,
            'ukuran_file'          => $file->getSize(),
            'mime_type'            => $file->getMimeType(),
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diupload.');
    }

    public function download(DokumenAndalalin $dokumen)
    {
        // Cek akses: pemohon hanya bisa download dokumennya sendiri, admin bisa semua
        if (!Auth::user()->isAdmin() && $dokumen->pengajuan->user_id !== Auth::id()) {
            abort(403);
        }

        if (!Storage::disk('public')->exists($dokumen->path_file)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($dokumen->path_file, $dokumen->nama_file_asli);
    }

    public function destroy(DokumenAndalalin $dokumen)
    {
        if ($dokumen->pengajuan->user_id !== Auth::id()) abort(403);
        if (!in_array($dokumen->pengajuan->status, ['draft', 'revisi'])) {
            return redirect()->back()->with('error', 'Dokumen tidak dapat dihapus pada status pengajuan saat ini.');
        }

        Storage::disk('public')->delete($dokumen->path_file);
        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
