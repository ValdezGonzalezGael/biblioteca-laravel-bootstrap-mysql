<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_bibliotecas', function (Blueprint $table) {
            $table->id('usuario_id');
            $table->string('nombre', 150);
            $table->string('apellidos', 200);
            $table->string('email', 255);
            $table->string('genero', 50);
            $table->string('matricula', 50)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_bibliotecas');
    }
};