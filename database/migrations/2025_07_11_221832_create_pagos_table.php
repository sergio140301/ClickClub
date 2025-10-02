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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->string('metodo_pago', 50);
            $table->decimal('monto', 10, 2);

            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('tipo_sesion_id');
            $table->unsignedBigInteger('cita_id');
            $table->unsignedBigInteger('lugar_id');

            $table->foreign('usuario_id')->references('usuario_id')->on('users')->onDelete('cascade');
            $table->foreign('tipo_sesion_id')->references('id')->on('tipo_sesions')->onDelete('cascade');
            $table->foreign('cita_id')->references('id')->on('citas')->onDelete('cascade');
            $table->foreign('lugar_id')->references('id')->on('lugars')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
