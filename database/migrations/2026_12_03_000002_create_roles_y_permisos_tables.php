<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Roles, permisos y sus tablas intermedias (modelos roles, Permisos, Rolusu y UserPermission).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('rol_id');
            $table->string('rol', 50)->unique();
            $table->string('descripcion')->nullable();
        });

        Schema::create('permisos', function (Blueprint $table) {
            $table->id('permiso_id');
            $table->string('permisos', 50)->unique();
            $table->timestamps();
        });

        Schema::create('rol_usu', function (Blueprint $table) {
            $table->id('rol_usu_id');
            $table->foreignId('usuario_id')->constrained('registro', 'usuario_id')->cascadeOnDelete();
            $table->foreignId('rol_id')->constrained('roles', 'rol_id')->cascadeOnDelete();
        });

        Schema::create('per_rol', function (Blueprint $table) {
            $table->foreignId('permiso_id')->constrained('permisos', 'permiso_id')->cascadeOnDelete();
            $table->foreignId('rol_id')->constrained('roles', 'rol_id')->cascadeOnDelete();
            $table->primary(['permiso_id', 'rol_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('per_rol');
        Schema::dropIfExists('rol_usu');
        Schema::dropIfExists('permisos');
        Schema::dropIfExists('roles');
    }
};
