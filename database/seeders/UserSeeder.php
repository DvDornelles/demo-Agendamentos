<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Carlos Navalha',
            'email' => 'carlos@barbearia.com',
            'password' => Hash::make('12345678'),
            'phone' => '51999990001',
            'role' => 'barber',
        ]);

        User::create([
            'name' => 'João Silva',
            'email' => 'joao@cliente.com',
            'password' => Hash::make('12345678'),
            'phone' => '51999990002',
            'role' => 'client',
        ]);
    }
}
