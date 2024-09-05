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
        Schema::create('exhorto_promocion', function (Blueprint $table) {
            $table->id('exhorto_nac_id');
            $table->string('folioOrigenPromocion')->nullable();
            $table->integer('fojas')->nullable();
            $table->date('fechaOrigen')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhorto_promocion');
    }
};
