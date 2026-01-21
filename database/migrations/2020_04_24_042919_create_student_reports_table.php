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
        Schema::create('student_reports', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uic')->index();
            $table->string('server')->index();
            $table->string('generate_by')->index();
            $table->string('context')->nullable();
            $table->string('date_range')->nullable();
            $table->text('file')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->text('exception')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_reports');
    }
};
