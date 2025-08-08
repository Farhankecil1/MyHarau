<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan', 10)->unique();
            $table->enum('tujuan', ['pengelola', 'polsek', 'puskesmas', 'pemadam']);
            $table->string('judul');
            $table->string('nama_pelapor');
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->string('kategori');
            $table->date('tanggal_kejadian');
            $table->string('lokasi_kejadian');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->enum('tingkat_urgency', ['Rendah', 'Sedang', 'Tinggi', 'Darurat']);
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'])->default('Menunggu');
            $table->text('keterangan_status')->nullable();
            $table->string('ditangani_oleh')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};