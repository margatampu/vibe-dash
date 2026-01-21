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
        Schema::create('terminologies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uic')->unique();
            $table->string('name');
            $table->text('description');
            $table->unsignedInteger('left_node')->index();
            $table->unsignedInteger('right_node')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terminologies');
    }
};
