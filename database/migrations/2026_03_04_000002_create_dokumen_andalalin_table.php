<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_andalalin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan_andalalin')->onDelete('cascade');
            $table->enum('jenis_dokumen', [
                'KTP Pemohon',
                'NPWP',
                'Akta Pendirian Perusahaan',
                'Surat Permohonan',
                'Izin Mendirikan Bangunan (IMB/PBG)',
                'Gambar Site Plan',
                'Gambar Denah Bangunan',
                'Dokumen Studi Andalalin',
                'Surat Kuasa',
                'Lainnya'
            ]);
            $table->string('nama_dokumen_lainnya')->nullable();
            $table->string('nama_file_asli');
            $table->string('path_file');
            $table->bigInteger('ukuran_file')->nullable()->comment('bytes');
            $table->string('mime_type')->nullable();
            $table->enum('status_verifikasi', ['belum_diverifikasi', 'valid', 'tidak_valid'])->default('belum_diverifikasi');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_andalalin');
    }
};
