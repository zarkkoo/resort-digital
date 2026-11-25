<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrador Resort',
                'email' => 'admin@resort.test',
                'age' => 35,
                'is_admin' => true,
            ],
            [
                'name' => 'Cliente Adulto',
                'email' => 'cliente@resort.test',
                'age' => 28,
                'is_admin' => false,
            ],
            [
                'name' => 'Cliente Menor',
                'email' => 'menor@resort.test',
                'age' => 16,
                'is_admin' => false,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [...$data, 'password' => Hash::make('password')]
            );
        }
    }
}
