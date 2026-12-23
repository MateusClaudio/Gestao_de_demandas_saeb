<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscritos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('curso_id')->constrained('cursos');
            $table->foreignId('status_id')->constrained('status');
            $table->float('horas_estudadas');
            $table->timestamps();

            $table->unique(['user_id', 'curso_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscritos');
    }
};