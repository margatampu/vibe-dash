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
            $table->unsignedTinyInteger('is_avatar_required')->after('use_mna')->default(0);
            $table->unsignedTinyInteger('is_send_sms')->after('use_mna')->default(0);
            $table->unsignedTinyInteger('is_send_email')->after('use_mna')->default(0);
            $table->unsignedTinyInteger('is_boarding_passed')->after('use_mna')->default(0);
            $table->unsignedTinyInteger('org_type')->after('use_mna')->default(0);
            $table->timestamp('expired_at')->after('student_counter')->nullable();
            $table->integer('max_student')->after('student_counter')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table->dropColumn([
                'is_avatar_required', 'is_send_sms', 'is_send_email', 'is_boarding_passed', 'org_type',
                'expired_at', 'max_student',
            ]);
        });
    }
};
