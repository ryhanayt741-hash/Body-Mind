<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nutritional_ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('unit_of_measurement')->nullable();
            $table->text('health_benefits')->nullable();
            $table->integer('calories')->nullable();
            $table->decimal('protein_content', 5, 2)->nullable();
            $table->decimal('fat_content', 5, 2)->nullable();
            $table->decimal('carbohydrates', 5, 2)->nullable();
            $table->decimal('fiber_content', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutritional_ingredients');
    }
};
