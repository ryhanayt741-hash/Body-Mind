<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('events', function (Blueprint $table) {
    $table->id();
    $table->string('title'); // عنوان الفعالية
    $table->text('description'); // تفاصيل الفعالية
    $table->string('location')->nullable(); // المكان (في الجيم أو أونلاين)
    $table->dateTime('start_time'); // وقت البدء
    $table->dateTime('end_time')->nullable(); // وقت الانتهاء
    $table->integer('max_participants')->nullable(); // الحد الأقصى للمشاركين
    $table->string('image_path')->nullable(); // صورة الفعالية لبروفايل الفلاتر
    $table->enum('status', ['upcoming', 'ongoing', 'completed', 'cancelled'])->default('upcoming');
    $table->timestamps();

    });
    }
    };

