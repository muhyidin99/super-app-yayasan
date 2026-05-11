<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('poin');
            $table->string('kategori');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('poin');
            $table->string('kategori');
            $table->string('tingkat')->nullable(); // sekolah, kecamatan, kabupaten, provinsi, nasional, internasional
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('poin_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->enum('tipe', ['prestasi', 'pelanggaran']);
            $table->morphs('ref'); // ref to pelanggaran or prestasi
            $table->integer('poin');
            $table->text('keterangan')->nullable();
            $table->date('tanggal');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poin_siswa');
        Schema::dropIfExists('prestasi');
        Schema::dropIfExists('pelanggaran');
    }
};
