<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('coach_id')->constrained('users')->onDelete('cascade');
            $table->decimal('rating', 2, 1); // من 1.0 إلى 5.0
            $table->text('comment')->nullable();
            $table->enum('type', ['coach', 'workout_plan']); // تقييم مدرب أو خطة تدريبية
            $table->unsignedBigInteger('plan_id')->nullable(); // إذا كان تقييم خطة
            $table->timestamps();

            // اللاعب يقيّم المدرب مرة وحدة بس
            $table->unique(['player_id', 'coach_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};