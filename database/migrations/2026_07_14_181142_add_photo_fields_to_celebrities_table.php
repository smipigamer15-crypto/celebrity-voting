<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('celebrities', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('photo_url');
            $table->string('photo_disk')->default('public')->after('photo_path');
        });
    }

    public function down()
    {
        Schema::table('celebrities', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'photo_disk']);
        });
    }
};