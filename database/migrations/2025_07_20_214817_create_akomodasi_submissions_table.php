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
        Schema::create('akomodasi_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->enum('tipe', ['Penginapan', 'Kendaraan']);
            $table->text('deskripsi');
            $table->text('alamat');
            $table->decimal('harga', 15, 2);
            $table->integer('kapasitas');
            $table->string('telepon');
            $table->text('fasilitas');
            $table->string('foto')->nullable(); // Single photo path
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            
            // Fields khusus penginapan
            $table->string('jenis_penginapan')->nullable();
            $table->integer('kamar_tersedia')->nullable();
            
            // Fields khusus kendaraan  
            $table->string('jenis_kendaraan')->nullable();
            $table->integer('unit_tersedia')->nullable();
            
            $table->text('rejection_reason')->nullable(); // Alasan penolakan
            $table->timestamp('reviewed_at')->nullable(); // Waktu review
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null'); // Admin yang review
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akomodasi_submissions');
    }
};
