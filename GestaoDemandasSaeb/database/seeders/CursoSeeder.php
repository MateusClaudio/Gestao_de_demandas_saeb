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
            $idBanco_Dados = DB::table('categorias')->where('nome', 'Banco_Dados')->value('id');
            $idBoasPraticas = DB::table('categorias')->where('nome', 'Boas_Práticas')->value('id');

            DB::table('cursos')->insert([
                ['nome' => 'Lógica de programação', 'categoria_id' => $idBackend, 'carga_horaria' => 40],
                ['nome' => 'HTML', 'categoria_id' => $idFrontend, 'carga_horaria' => 40],
                ['nome' => 'CSS', 'categoria_id' => $idFrontend, 'carga_horaria' => 8],
                ['nome' => 'CSS Grid', 'categoria_id' => $idFrontend, 'carga_horaria' => 1.5],
                ['nome' => 'CSS Flexbox', 'categoria_id' => $idFrontend, 'carga_horaria' => 1.5],
                ['nome' => 'PHP básico', 'categoria_id' => $idBackend, 'carga_horaria' => 40],
                ['nome' => 'PHP POO', 'categoria_id' => $idBackend, 'carga_horaria' => 40],
                ['nome' => 'UML', 'categoria_id' => $idBoasPraticas, 'carga_horaria' => 5],
                ['nome' => 'Modelagem de dados', 'categoria_id' => $idBanco_Dados, 'carga_horaria' => 0],
                ['nome' => 'Banco de Dados', 'categoria_id' => $idBanco_Dados, 'carga_horaria' => 0],
                ['nome' => 'Banco de Dados ACID', 'categoria_id' => $idBanco_Dados, 'carga_horaria' => 0],
            ]);
        }
    }
}
