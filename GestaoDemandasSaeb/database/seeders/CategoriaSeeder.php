<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('categorias')->count() === 0) {
            DB::table('categorias')->insert([
                ['nome' => 'Frontend'],
                ['nome' => 'Backend'],
                ['nome' => 'Banco_Dados'],
                ['nome' => 'Boas_Praticas'],
            ]);
        }
    }
}
