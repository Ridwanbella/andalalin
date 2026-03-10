<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_andalalin', function (Blueprint $table) {
            $table->string('bangkitan')->nullable()->after('nama_perusahaan');
            $table->string('kategori_bangkitan')->nullable()->after('bangkitan');
            $table->string('sub_kategori_1')->nullable()->after('kategori_bangkitan');
            $table->string('sub_kategori_2')->nullable()->after('sub_kategori_1');
            $table->string('kapasitas_jenis')->nullable()->after('sub_kategori_2');
            $table->string('kapasitas_riil')->nullable()->after('kapasitas_jenis');
            $table->string('no_surat_permohonan')->nullable()->after('kapasitas_riil');
            $table->enum('tipe_kegiatan', ['Pembangunan', 'Pengembangan'])->nullable()->after('no_surat_permohonan');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_andalalin', function (Blueprint $table) {
            $table->dropColumn([
                'bangkitan', 'kategori_bangkitan', 'sub_kategori_1',
                'sub_kategori_2', 'kapasitas_jenis', 'kapasitas_riil',
                'no_surat_permohonan', 'tipe_kegiatan',
            ]);
        });
    }
};
