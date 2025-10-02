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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id');
            $table->date('fecha');
            $table->time('hora');
            $table->unsignedBigInteger('tipo_sesion_id');
            $table->unsignedBigInteger('lugar_id')->nullable();
            $table->boolean('confirmada')->default(false);

            $table->timestamps();

            // Llaves foráneas
            $table->foreign('usuario_id')->references('usuario_id')->on('users')->onDelete('cascade');
            $table->foreign('tipo_sesion_id')->references('id')->on('tipo_sesions')->onDelete('cascade');
            $table->foreign('lugar_id')->references('id')->on('lugars')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
