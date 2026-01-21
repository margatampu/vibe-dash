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
            $table->dropColumn(['group_id', 'partner_id']);
        });

        Schema::table('organisations', function (Blueprint $table) {
            $table->unsignedInteger('china_group_id')->after('timezone')->nullable();
            $table->unsignedInteger('china_partner_id')->after('timezone')->nullable();
            $table->unsignedInteger('global_group_id')->after('timezone')->nullable();
            $table->unsignedInteger('global_partner_id')->after('timezone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table->dropColumn(['global_partner_id', 'global_group_id', 'china_partner_id', 'china_group_id']);
        });

        Schema::table('organisations', function (Blueprint $table) {
            $table->unsignedInteger('group_id')->after('timezone')->nullable();
            $table->unsignedInteger('partner_id')->after('timezone')->nullable();
        });
    }
};
