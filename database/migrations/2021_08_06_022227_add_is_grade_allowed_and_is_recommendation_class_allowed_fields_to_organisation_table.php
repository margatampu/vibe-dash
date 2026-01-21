<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table->tinyInteger('is_recommendation_class_allowed')->default(0)->after('is_grade_enabled');
            $table->tinyInteger('is_grade_allowed')->default(0)->after('is_grade_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table->dropColumn(['is_grade_allowed', 'is_recommendation_class_allowed']);
        });
    }
};
