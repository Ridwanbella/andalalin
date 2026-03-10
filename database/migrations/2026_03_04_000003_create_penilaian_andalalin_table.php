<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_andalalin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan_andalalin')->onDelete('cascade');
            $table->foreignId('penilai_id')->constrained('users');

            // Hasil Penilaian Teknis
            $table->decimal('bangkitan_perjalanan', 10, 2)->nullable()->comment('smp/jam');
            $table->decimal('tarikan_perjalanan', 10, 2)->nullable()->comment('smp/jam');
            $table->decimal('volume_lalu_lintas', 10, 2)->nullable()->comment('smp/jam');
            $table->decimal('kapasitas_jalan', 10, 2)->nullable()->comment('smp/jam');
            $table->decimal('derajat_kejenuhan', 5, 3)->nullable()->comment('nilai V/C ratio');
            $table->enum('tingkat_pelayanan', ['A', 'B', 'C', 'D', 'E', 'F'])->nullable();

            // Rekomendasi
            $table->text('rekomendasi_teknis')->nullable();
            $table->text('rekomendasi_mitigasi')->nullable();
            $table->text('catatan_penilaian')->nullable();

            // Keputusan
            $table->enum('hasil', ['disetujui', 'ditolak', 'revisi'])->nullable();
            $table->text('alasan_keputusan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_andalalin');
    }
};
