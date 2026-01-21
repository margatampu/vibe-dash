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
            $table->string('dsa_menu_type')->default('studypath')->after('is_auto_neojr_plus_to_neo_prep_plus');
            $table->tinyInteger('study_type_ct')->default(0)->after('dsa_menu_type');
            $table->tinyInteger('study_type_mt')->default(0)->after('study_type_ct');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table->dropColumn(['dsa_menu_type', 'study_type_ct', 'study_type_mt']);
        });
    }
};
