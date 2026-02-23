<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@support.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Agente 1',
            'email'    => 'agente@support.com',
            'password' => Hash::make('password'),
            'role'     => 'agent',
        ]);

        User::create([
            'name'     => 'Cliente 1',
            'email'    => 'cliente@support.com',
            'password' => Hash::make('password'),
            'role'     => 'client',
        ]);
    }
}
