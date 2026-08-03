


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // نتحقق أولاً من عدم وجود الأعمدة لتجنب تكرارها
            if (!Schema::hasColumn('users', 'daily_score')) {
                $table->integer('daily_score')->default(0)->nullable();
            }
            if (!Schema::hasColumn('users', 'weekly_score')) {
                $table->integer('weekly_score')->default(0)->nullable();
            }
            if (!Schema::hasColumn('users', 'monthly_score')) {
                $table->integer('monthly_score')->default(0)->nullable();
            }
            if (!Schema::hasColumn('users', 'yearly_score')) {
                $table->integer('yearly_score')->default(0)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['daily_score', 'weekly_score', 'monthly_score', 'yearly_score']);
        });
    }

};
