<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_bangkitan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('kategori_bangkitan')->onDelete('cascade');
            $table->enum('level', ['bangkitan', 'kategori', 'sub_kategori_1', 'sub_kategori_2', 'kapasitas_jenis']);
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['parent_id', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_bangkitan');
    }
};
