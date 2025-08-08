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
        Schema::table('akomodasis', function (Blueprint $table) {
            // Check if columns don't exist before adding
            if (!Schema::hasColumn('akomodasis', 'kamar_tersedia')) {
                $table->integer('kamar_tersedia')->nullable()->after('fasilitas');
            }
            if (!Schema::hasColumn('akomodasis', 'unit_tersedia')) {
                $table->integer('unit_tersedia')->nullable()->after('kamar_tersedia');
            }
            // Add user_id column
            if (!Schema::hasColumn('akomodasis', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('akomodasis', function (Blueprint $table) {
            if (Schema::hasColumn('akomodasis', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('akomodasis', 'unit_tersedia')) {
                $table->dropColumn('unit_tersedia');
            }
            if (Schema::hasColumn('akomodasis', 'kamar_tersedia')) {
                $table->dropColumn('kamar_tersedia');
            }
        });
    }
};
