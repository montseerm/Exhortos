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
        if (!Schema::hasTable('exhorto_promocion_archivo')) {
            Schema::create('exhorto_promocion_archivo', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('exhorto_nac_id');
                $table->string('nombre_archivo', 50)->nullable();
                $table->binary('archivo')->nullable();
                $table->string('tipo', 3)->nullable();
                $table->string('clase', 2)->nullable();
                $table->string('origen', 1)->nullable();
                $table->unsignedInteger('num_paginas');
                $table->string('observaciones', 500)->nullable();
                $table->boolean('estado')->nullable();
                $table->timestamp('sys_ins_time')->nullable();
                $table->string('sys_ins_user', 20)->nullable();
                $table->timestamps();

                // Definición de la clave foránea
                $table->foreign('exhorto_nac_id')->references('exhorto_nac_id')->on('exhorto_promocion')->onDelete('cascade');
            });
        }
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhorto_promocion_archivo');
    }
};
