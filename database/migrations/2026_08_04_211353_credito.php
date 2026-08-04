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
        Schema::create('creditos', function (Blueprint $table) {
            $table->id();
            $table->string('cedula', 10);
            $table->string('nombres', 50);
            $table->string('apellidos', 50);
            $table->integer('plazo')->nullable();
            $table->decimal('tasaInteres', 5, 2)->nullable();
            $table->decimal('valorCredito', 10, 2);
            $table->decimal('cuota', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
