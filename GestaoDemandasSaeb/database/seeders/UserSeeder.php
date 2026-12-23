<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!User::where('email', 'mateusclaudio.dev@gmail.com')->first()) {
            $superAdmin = User::create([
                'name' => 'Mateus',
                'email' => 'mateusclaudio.dev@gmail.com',
                'matricula' => '92191497',
                'email_verified_at' => now(),
                'password' => Hash::make('123456a', ['rounds' => 12]),
            ]);
        }
        if (!User::where('email', 'teste@gmail.com')->first()) {
            $superAdmin = User::create([
                'name' => 'Teste',
                'email' => 'teste@gmail.com',
                'matricula' => '12345678',
                'email_verified_at' => now(),
                'password' => Hash::make('123456a', ['rounds' => 12]),
            ]);
        }
        if (!User::where('email', 'teste1@gmail.com')->first()) {
            $superAdmin = User::create([
                'name' => 'Teste1',
                'email' => 'teste1@gmail.com',
                'matricula' => '1234567',
                'email_verified_at' => now(),
                'password' => Hash::make('123456a', ['rounds' => 12]),
            ]);
        }
        if (!User::where('email', 'teste2@gmail.com')->first()) {
            $superAdmin = User::create([
                'name' => 'Teste2',
                'email' => 'teste2@gmail.com',
                'matricula' => '123456',
                'email_verified_at' => now(),
                'password' => Hash::make('123456a', ['rounds' => 12]),
            ]);
        }
        if (!User::where('email', 'teste3@gmail.com')->first()) {
            $superAdmin = User::create([
                'name' => 'Teste3',
                'email' => 'teste3@gmail.com',
                'matricula' => '12345',
                'email_verified_at' => now(),
                'password' => Hash::make('123456a', ['rounds' => 12]),
            ]);
        }
    }
}
