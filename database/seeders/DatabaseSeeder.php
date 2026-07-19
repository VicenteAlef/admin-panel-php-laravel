<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criação do usuário Root a partir das variáveis do .env
        User::updateOrCreate(
            ['email' => env('ROOT_USER_EMAIL')],
            [
                'name' => env('ROOT_USER_NAME', 'Admin Root'),
                'password' => Hash::make(env('ROOT_USER_PASSWORD', 'password')),
                'role' => 'admin',
                'status' => true,
            ]
        );
    }
}
