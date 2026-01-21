<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('imports', function (Blueprint $table) {
            DB::statement('ALTER TABLE imports MODIFY log longtext;');
            DB::statement('ALTER TABLE imports MODIFY `rows` longtext;');
            DB::statement('ALTER TABLE imports MODIFY exception longtext;');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('imports', function (Blueprint $table) {
            //
        });
    }
};
