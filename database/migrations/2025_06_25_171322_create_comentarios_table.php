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
        Schema::create('comentarios', function (Blueprint $table) {
            $table->id('comentario_id');
            $table->string('comentario',500);
            $table->unsignedBigInteger('usuario_id');
             $table->unsignedTinyInteger('valoracion')->nullable();
            $table->foreign('usuario_id')->references('usuario_id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

  
    public function down(): void
    {
        Schema::dropIfExists('comentarios');
        
    }
};
