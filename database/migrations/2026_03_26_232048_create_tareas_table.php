<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('maestro_id');
            $table->unsignedBigInteger('grupo_id');
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->date('fecha_entrega')->nullable();
            $table->timestamps();

            $table->foreign('maestro_id')->references('id')->on('users');
            $table->foreign('grupo_id')->references('id')->on('grupos');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};