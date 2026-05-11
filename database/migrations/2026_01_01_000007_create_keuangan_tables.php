<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biaya_spp', function (Blueprint $table) {
            $table->id();
            $table->string('tingkat'); // 7,8,9,10,11,12 atau 'all'
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->decimal('jumlah', 12, 2);
            $table->timestamps();
            $table->unique(['tingkat', 'tahun_ajaran_id']);
        });

        Schema::create('pembayaran_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('biaya_spp_id')->constrained('biaya_spp')->cascadeOnDelete();
            $table->tinyInteger('bulan'); // 1-12
            $table->year('tahun');
            $table->decimal('jumlah', 12, 2);
            $table->enum('status', ['lunas', 'kurang', 'batal'])->default('lunas');
            $table->date('tanggal_bayar');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['siswa_id', 'biaya_spp_id', 'bulan', 'tahun']);
        });

        Schema::create('kas', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['masuk', 'keluar']);
            $table->string('kategori'); // SPP, Donasi, BOS, Operasional, Lainnya
            $table->decimal('jumlah', 12, 2);
            $table->text('keterangan')->nullable();
            $table->date('tanggal');
            $table->string('bukti')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas');
        Schema::dropIfExists('pembayaran_spp');
        Schema::dropIfExists('biaya_spp');
    }
};
