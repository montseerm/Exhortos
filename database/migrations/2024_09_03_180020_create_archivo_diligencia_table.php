<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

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
            $table->binary('archivo')->nullable();
            $table->string('tipo', 3);
            $table->boolean('estado')->default(1);
            $table->timestamps();

            $table->foreign('diligencia_nac_id')->references('id')->on('exhorto_diligencia')->onDelete('cascade');
        });

        DB::statement('ALTER TABLE `archivo_diligencia` MODIFY `archivo` LONGBLOB');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archivo_diligencia');
    }
};
