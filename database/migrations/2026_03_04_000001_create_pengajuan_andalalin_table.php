<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_andalalin', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_registrasi')->unique()->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Data Pemohon
            $table->string('nama_pemohon');
            $table->string('jabatan_pemohon')->nullable();
            $table->string('no_hp_pemohon', 20);
            $table->string('email_pemohon');
            $table->text('alamat_pemohon');
            $table->string('nama_perusahaan')->nullable();

            // Data Proyek / Kegiatan
            $table->string('nama_proyek');
            $table->enum('jenis_bangunan', [
                'Pusat Perbelanjaan',
                'Apartemen / Perumahan',
                'Perkantoran',
                'Hotel',
                'Rumah Sakit',
                'Sekolah / Universitas',
                'Industri / Gudang',
                'Fasilitas Olahraga',
                'Terminal / Stasiun',
                'Lainnya'
            ]);
            $table->string('jenis_bangunan_lainnya')->nullable();
            $table->text('lokasi_proyek');
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten_kota')->nullable();
            $table->decimal('luas_lahan', 15, 2)->nullable()->comment('m2');
            $table->decimal('luas_lantai_dasar', 15, 2)->nullable()->comment('m2');
            $table->decimal('total_luas_lantai', 15, 2)->nullable()->comment('m2');
            $table->integer('jumlah_lantai')->nullable();
            $table->integer('kapasitas')->nullable()->comment('unit/kamar/kursi');
            $table->integer('jumlah_parkir_mobil')->nullable();
            $table->integer('jumlah_parkir_motor')->nullable();
            $table->text('rencana_akses_masuk')->nullable();
            $table->year('tahun_rencana_operasi')->nullable();

            // Status Pengajuan
            $table->enum('status', [
                'draft',
                'diajukan',
                'diverifikasi',
                'dinilai',
                'disetujui',
                'ditolak',
                'revisi'
            ])->default('draft');

            $table->text('catatan_admin')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('tanggal_diajukan')->nullable();
            $table->timestamp('tanggal_diverifikasi')->nullable();
            $table->timestamp('tanggal_keputusan')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users');
            $table->foreignId('dinilai_oleh')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_andalalin');
    }
};
