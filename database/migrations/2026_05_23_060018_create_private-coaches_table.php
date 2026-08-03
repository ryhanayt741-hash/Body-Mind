<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('private_coaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('player_id')->constrained('users')->onDelete('cascade');
            $table->date('started_at')->nullable();
            $table->timestamps();

            // منع تكرار نفس العلاقة
            $table->unique(['coach_id', 'player_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('private_coaches');
    }
};
