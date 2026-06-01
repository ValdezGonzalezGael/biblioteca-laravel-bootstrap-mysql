<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id('historial_id');

            $table->unsignedBigInteger('libro_id');
            $table->unsignedBigInteger('usuario_id');

            $table->date('prestamo');
            $table->date('devolucion')->nullable();

            $table->timestamps();

            $table->foreign('libro_id')
                ->references('libro_id')
                ->on('libros')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('usuario_id')
                ->references('usuario_id')
                ->on('usuario_bibliotecas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};