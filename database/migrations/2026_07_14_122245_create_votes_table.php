<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('winner_id')->constrained('celebrities')->onDelete('cascade');
            $table->foreignId('loser_id')->constrained('celebrities')->onDelete('cascade');
            $table->string('ip', 45)->index();
            $table->string('session_id')->nullable();
            $table->timestamps();
            
            $table->index(['winner_id', 'loser_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};