<?php

namespace App\Http\Controllers;

use App\Models\Kabupaten;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $kabupatenList = Kabupaten::orderBy('nama')->get();
        return view('pemohon.lokasi', compact('kabupatenList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kabupaten_id' => 'required|exists:kabupaten,id',
        ]);

        $kabupaten = Kabupaten::findOrFail($request->kabupaten_id);

        session([
            'lokasi_kabupaten_id'   => $kabupaten->id,
            'lokasi_kabupaten_nama' => $kabupaten->nama,
        ]);

        return redirect()->route('pemohon.dashboard')
            ->with('success', 'Lokasi berhasil dipilih: ' . $kabupaten->nama);
    }
}
