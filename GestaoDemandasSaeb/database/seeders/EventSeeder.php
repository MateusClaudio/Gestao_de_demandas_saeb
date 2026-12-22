<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $idUser = DB::table('users')->where('email', 'mateusclaudio.dev@gmail.com')->value('id_users');

        DB::table('events')->upsert(
            [
                [
                    'title' => 'Reunião de equipe',
                    'color' => '#3b82f6',
                    'start' => '2026-12-15 09:00:00',
                    'end'   => '2026-12-15 10:30:00',
                    'user_id' => $idUser,
                ],
                [
                    'title' => 'Entrega do projeto',
                    'color' => '#10b981',
                    'start' => '2026-12-18 14:00:00',
                    'end'   => '2026-12-18 16:00:00',
                    'user_id' => $idUser,
                ],
            ],
            ['title', 'start'], // colunas usadas para evitar duplicidade
            ['color', 'end']     // colunas atualizadas se já existir
        );
    }
}
