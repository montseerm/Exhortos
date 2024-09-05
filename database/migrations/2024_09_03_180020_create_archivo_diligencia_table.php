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
        Schema::create('archivo_diligencia', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('diligencia_nac_id');
            $table->string('nombre_archivo', 50);
            $table->binary('archivo');
            $table->string('tipo', 3);
            $table->string('clase', 2);
            $table->string('origen', 1);
            $table->unsignedInteger('num_paginas');
            $table->string('observaciones', 500)->nullable();
            $table->boolean('estado');
            $table->timestamp('sys_ins_time')->nullable();
            $table->string('sys_ins_user', 20)->nullable();
            $table->timestamps();

            $table->foreign('diligencia_nac_id')->references('exhortoId')->on('exhorto_diligencia')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archivo_diligencia');
    }
};
