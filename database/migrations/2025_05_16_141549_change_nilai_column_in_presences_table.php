<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presences', function (Blueprint $table) {
            // Ubah kolom nilai dari enum ke string (nullable)
            $table->string('nilai')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('presences', function (Blueprint $table) {
            // Kembalikan ke enum seperti sebelumnya jika rollback
            $table->enum('nilai', ['sangat_baik', 'baik', 'cukup', 'tidak_aktif'])
                  ->nullable()
                  ->change();
        });
    }
};
