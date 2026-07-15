<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('celebrities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('photo_url')->nullable();
            $table->integer('elo_rating')->default(1200);
            $table->integer('wins')->default(0);
            $table->integer('losses')->default(0);
            $table->timestamps();
            
            $table->index('elo_rating');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('celebrities');
    }
};