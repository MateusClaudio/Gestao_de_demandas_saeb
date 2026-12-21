<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CursoSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('cursos')->count() === 0) {
            $idFrontend = DB::table('categorias')->where('nome', 'Frontend')->value('id');
            $idBackend = DB::table('categorias')->where('nome', 'Backend')->value('id');
            $idAndamento = DB::table('status')->where('nome', 'Andamento')->value('id');
            $idPendente = DB::table('status')->where('nome', 'Pendente')->value('id');

            DB::table('cursos')->insert([
                ['nome' => 'Lógica de programação', 'categoria_id' => $idBackend, 'status_id' => $idAndamento, 'carga_horaria' => 100],
                ['nome' => 'React', 'categoria_id' => $idFrontend, 'status_id' => $idPendente, 'carga_horaria' => 60],
            ]);
        }
    }
}
