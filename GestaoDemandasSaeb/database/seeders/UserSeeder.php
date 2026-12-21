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
    }
}
