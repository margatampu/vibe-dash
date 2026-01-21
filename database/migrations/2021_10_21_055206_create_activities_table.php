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
        Schema::create('activities', function (Blueprint $table) {
            $table->increments('id');
            $table->string('plan')->index();
            $table->string('level')->index();
            $table->string('name');
            $table->text('text_file')->nullable();
            $table->text('graphics_file')->nullable();
            $table->bigInteger('lower_range')->default(0);
            $table->bigInteger('upper_range')->default(0);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('activity_id');
            $table->string('class_uic');
            $table->timestamp('last_accessed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('activities');
    }
};
