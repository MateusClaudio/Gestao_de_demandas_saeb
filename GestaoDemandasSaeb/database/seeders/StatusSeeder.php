<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('status')->count() === 0) {
            DB::table('status')->insert([
                ['nome' => 'Concluído'],
                ['nome' => 'Andamento'],
                ['nome' => 'Pendente'],
            ]);
        }
    }
}
