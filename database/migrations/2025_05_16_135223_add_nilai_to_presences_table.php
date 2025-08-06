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
    Schema::table('presences', function (Blueprint $table) {
        $table->enum('nilai', ['sangat_baik', 'baik', 'cukup', 'tidak_aktif'])
              ->nullable()
              ->after('status');
    });
   }

    public function down(): void
    {
    Schema::table('presences', function (Blueprint $table) {
        $table->dropColumn('nilai');
    });
    }

};
