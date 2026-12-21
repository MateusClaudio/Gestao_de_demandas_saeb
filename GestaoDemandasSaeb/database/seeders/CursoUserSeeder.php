<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CursoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('curso_user')->count() === 0) {
            $idCurso = DB::table('cursos')->where('nome', 'Lógica de programação')->value('id');
            $idUser = DB::table('users')->where('email', 'mateusclaudio.dev@gmail.com')->value('id_users');

            DB::table('curso_user')->insert([
                ['curso_id' => $idCurso, 'user_id' => $idUser, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}
