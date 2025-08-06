<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPhotoToPresencesTable extends Migration
{
    public function up()
    {
        Schema::table('presences', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('activity'); // tambahkan kolom photo
        });
    }

    public function down()
    {
        Schema::table('presences', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
}
