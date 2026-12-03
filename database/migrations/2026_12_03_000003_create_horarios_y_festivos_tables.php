<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Horarios de cada usuario y festivos agregados a mano (modelos Horario y Festivos).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id('horario_id');
            $table->foreignId('usuario_id')->constrained('registro', 'usuario_id')->cascadeOnDelete();
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('festivos', function (Blueprint $table) {
            $table->id('festivo_id');
            $table->unsignedTinyInteger('dia');
            $table->unsignedTinyInteger('mes');
            $table->string('descripcion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('festivos');
        Schema::dropIfExists('horarios');
    }
};
