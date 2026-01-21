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
            $table->unsignedTinyInteger('is_mvp_mylesson_enabled')->after('cert_plans')->default(0);
            $table->unsignedTinyInteger('is_mvp_teacher_enabled')->after('cert_plans')->default(0);
            $table->unsignedTinyInteger('is_mvp_active')->after('cert_plans')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table->dropColumn(['is_mvp_active', 'is_mvp_teacher_enabled', 'is_mvp_mylesson_enabled']);
        });
    }
};
