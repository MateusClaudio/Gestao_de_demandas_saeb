<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class InscritoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('inscritos')->count() === 0) {
            $idCurso = DB::table('cursos')->where('nome', 'Lógica de programação')->value('id');
            $idCurso1 = DB::table('cursos')->where('nome', 'HTML')->value('id');
            $idCurso2 = DB::table('cursos')->where('nome', 'CSS')->value('id');
            $idCurso3 = DB::table('cursos')->where('nome', 'CSS Grid')->value('id');
            $idCurso4 = DB::table('cursos')->where('nome', 'UML')->value('id');
            $idCurso5 = DB::table('cursos')->where('nome', 'Modelagem de Dados')->value('id');

            $idUser = DB::table('users')->where('email', 'mateusclaudio.dev@gmail.com')->value('id');
            $idUser1 = DB::table('users')->where('email', 'teste@gmail.com')->value('id');
            $idUser2 = DB::table('users')->where('email', 'teste1@gmail.com')->value('id');
            $idUser3 = DB::table('users')->where('email', 'teste2@gmail.com')->value('id');
            $idUser4 = DB::table('users')->where('email', 'teste3@gmail.com')->value('id');

            DB::table('inscritos')->insert([
                ['curso_id' => $idCurso1, 'user_id' => $idUser1, 'status_id' => 1, 'horas_estudadas' => '10', 'created_at' => now(), 'updated_at' => now()],
                ['curso_id' => $idCurso2, 'user_id' => $idUser2, 'status_id' => 1, 'horas_estudadas' => '20', 'created_at' => now(), 'updated_at' => now()],
                ['curso_id' => $idCurso3, 'user_id' => $idUser3, 'status_id' => 1, 'horas_estudadas' => '30', 'created_at' => now(), 'updated_at' => now()],
                ['curso_id' => $idCurso4, 'user_id' => $idUser4, 'status_id' => 1, 'horas_estudadas' => '40', 'created_at' => now(), 'updated_at' => now()],
                ['curso_id' => $idCurso5, 'user_id' => $idUser4, 'status_id' => 1, 'horas_estudadas' => '50', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}
