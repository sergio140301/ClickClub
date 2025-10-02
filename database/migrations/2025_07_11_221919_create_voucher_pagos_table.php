<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voucher_pagos', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('pago_id');
            $table->unsignedBigInteger('lugar_id');
            $table->unsignedBigInteger('cita_id');
            $table->unsignedBigInteger('tipo_sesion_id');
            $table->string('estado')->default('pendiente');
            $table->string('metodo_pago')->nullable();
            $table->boolean('reagendado')->default(false);

           $table->foreign('usuario_id')->references('usuario_id')->on('users')->onDelete('cascade');
            $table->foreign('pago_id')->references('id')->on('pagos')->onDelete('cascade');
            $table->foreign('lugar_id')->references('id')->on('lugars')->onDelete('cascade');
            $table->foreign('cita_id')->references('id')->on('citas')->onDelete('cascade');
            $table->foreign('tipo_sesion_id')->references('id')->on('tipo_sesions')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_pagos');
    }
};
