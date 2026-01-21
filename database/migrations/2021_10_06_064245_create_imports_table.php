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
        Schema::create('imports', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('of')->index();
            $table->string('uic');
            $table->string('server');
            $table->text('payload');
            $table->text('file')->nullable();
            $table->unsignedTinyInteger('status')->index()->default(0);
            $table->text('log')->nullable();
            $table->text('rows')->nullable(); // data that inserted
            $table->text('exception')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imports');
    }
};
