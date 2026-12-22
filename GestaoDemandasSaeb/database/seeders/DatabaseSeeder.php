<?php

namespace Database\Seeders;

use App\Models\Inscrito;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategoriaSeeder::class,
            StatusSeeder::class,
            UserSeeder::class,
            CursoSeeder::class,
            InscritoSeeder::class,
            EventSeeder::class,
        ]);
    }
}
