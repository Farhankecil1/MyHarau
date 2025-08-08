<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('akomodasis', function (Blueprint $table) {
            // Update existing foto column from JSON to single string if needed
            // This migration is safe to run multiple times
            DB::statement('UPDATE akomodasis SET foto = JSON_UNQUOTE(JSON_EXTRACT(foto, "$[0]")) WHERE JSON_VALID(foto)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse operation needed as this is a data conversion
    }
};
