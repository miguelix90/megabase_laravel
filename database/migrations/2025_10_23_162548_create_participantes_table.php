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
        Schema::create('participantes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_unico')->unique()->comment('Código único del participante (ej: G01_A0001)');
            $table->tinyInteger('sexo')->nullable()->comment('1=Hombre, 2=Mujer, 3=Otro, -7777=NA, -8888=Missing');
            $table->date('fecha_nacimiento')->nullable()->comment('Fecha de nacimiento (1900-01-01 = Missing)');
            $table->boolean('externo')->nullable()->comment('Indica si el participante es externo');
            $table->boolean('adoptado')->nullable()->comment('Indica si el participante es adoptado');
            $table->boolean('excluido')->nullable()->default(false)->comment('Indica si el participante está excluido');
            $table->text('motivo_exclusion')->nullable()->comment('Motivo de exclusión del participante');
            $table->tinyInteger('grupo')->nullable()->comment('1=Paciente, 2=Control, 3=Padre/Madre, 4=Hermano/Hermana, 5=Otro, -7777=NA, -8888=Missing');
           $table->integer('centro')->nullable()->comment('Centro asociado al participante, basado en CentroEnum');
            $table->timestamps();

            // Índices para mejorar rendimiento en búsquedas
            $table->index('codigo_unico');
            $table->index('grupo');
            $table->index('centro');
            $table->index('excluido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participantes');
    }
};
