<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveRoleColumnFromUsersTable extends Migration
{
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // Menghapus kolom 'role' dari tabel 'users'
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // Menambahkan kembali kolom 'role' jika rollback
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->nullable();
        });
    }
}
