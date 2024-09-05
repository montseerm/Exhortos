<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('exhorto_diligencia', function (Blueprint $table) {
            $table->id('exhortoId');
            $table->unsignedBigInteger('respuestaOrigenId')->unique();
            $table->unsignedBigInteger('municipioTurnadoId')->unique();
            $table->unsignedBigInteger('areaTurnadoId')->nullable();
            $table->string('areaTurnadoNombre');
            $table->string('numeroExhorto');
            $table->string('tipoDiligenciado');
            $table->text('observaciones')->nullable();
            // $table->json('archivos')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhorto_diligencia');
    }
};
