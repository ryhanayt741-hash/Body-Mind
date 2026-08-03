<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_meals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meal_id')->constrained('meals')->onDelete('cascade');
            $table->integer('total_calons')->nullable();
            $table->foreignId('player_id')->constrained('users')->onDelete('cascade');
            $table->date('plan_start_date')->nullable();
            $table->decimal('required_water', 5, 2)->nullable();
            $table->decimal('amount', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_meals');
    }
};
