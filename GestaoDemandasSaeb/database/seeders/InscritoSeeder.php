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
            $idUser = DB::table('users')->where('email', 'mateusclaudio.dev@gmail.com')->value('id_users');

            DB::table('inscritos')->insert([
                ['curso_id' => $idCurso, 'user_id' => $idUser, 'status_id' => 1, 'horas_estudadas' => '0', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}
