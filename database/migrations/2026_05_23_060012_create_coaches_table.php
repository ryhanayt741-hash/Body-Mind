<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('password');
            $table->string('phone_number', 18)->nullable();
            $table->string('registration')->nullable();
            $table->text('Reviews')->nullable();
            $table->string('photo_path')->nullable();
            $table->decimal('rating', 3, 2)->nullable();
            $table->text('bio')->nullable();
            $table->string('certificate')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coaches');
    }
};
