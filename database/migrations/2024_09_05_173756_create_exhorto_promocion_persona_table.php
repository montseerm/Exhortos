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
    Schema::create('exhorto_promocion_persona', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('exhorto_nac_id')->nullable();

        $table->string('tipo_persona')->nullable();
        $table->string('primer_apellido')->nullable();
        $table->string('segundo_apellido')->nullable();
        $table->string('nombre')->nullable();
        $table->string('identificacion')->nullable();
        $table->string('razon_social')->nullable();
        $table->string('pais')->nullable();
        $table->string('entidad_federativa')->nullable();
        $table->string('municipio')->nullable();
        $table->string('calle')->nullable();
        $table->string('colonia')->nullable();
        $table->string('codigo_postal')->nullable();
        $table->integer('empresa_id')->nullable();

        $table->timestamp('sys_ins_time')->nullable();
        $table->string('sys_ins_user')->nullable();
        $table->string('sys_ins_ubic')->nullable();
        $table->timestamp('sys_upd_time')->nullable();
        $table->string('sys_upd_user')->nullable();
        $table->string('sys_upd_ubic')->nullable();
        $table->string('correo_electronico')->nullable();

        $table->timestamps();

        $table->foreign('exhorto_nac_id')->references('exhorto_nac_id')->on('exhorto_promocion')->onDelete('cascade');
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhorto_promocion_persona');
    }
};
