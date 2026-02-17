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
    Schema::create('cuentas_receptoras', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->unsignedBigInteger('plataforma_pago_id');
        $table->string('tipo_cuenta'); 
        $table->string('numero_cuenta')->nullable(); 
        $table->string('correo_paypal')->nullable(); 
        $table->string('banco')->nullable(); 
        $table->string('titular');
        $table->string('mp_collector_id')->nullable(); 
        $table->timestamps();

        $table->foreign('plataforma_pago_id')
              ->references('id')->on('plataforma_pagos')
              ->onDelete('cascade');

        $table->unique(['plataforma_pago_id', 'mp_collector_id']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas_receptoras');
    }
};
