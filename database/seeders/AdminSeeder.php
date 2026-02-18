<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Crea un usuario administrador por defecto.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@plataforma.local'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'role' => Role::Admin,
            ]
        );
    }
}
