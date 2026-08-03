<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('user_progress', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->decimal('weight', 5, 2)->nullable();
    $table->decimal('fat_percentage', 5, 2)->nullable();
    $table->decimal('muscle_mass', 5, 2)->nullable();
    $table->text('note')->nullable();
    $table->date('record_date');
    $table->foreignId('workout_id')->constrained('workouts')->onDelete('cascade');
    $table->timestamps();

});
    }


    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};
