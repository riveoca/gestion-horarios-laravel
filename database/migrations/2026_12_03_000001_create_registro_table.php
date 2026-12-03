<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Usuarios de la aplicación (modelo Usuarios).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registro', function (Blueprint $table) {
            $table->id('usuario_id');
            $table->string('usuario')->unique();
            $table->string('clave');
            $table->string('nombre');
            $table->string('cedula')->nullable();
            $table->boolean('state')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registro');
    }
};
