<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias');
            $table->foreignId('status_id')->constrained('status');
            $table->string('nome');
            $table->float('carga_horaria');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Cursos');
    }
};