<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdmin = Rol::where('nombre', 'admin')->firstOrFail();
        $rolEditor = Rol::where('nombre', 'editor')->firstOrFail();

        User::firstOrCreate(
            ['email' => 'admin@unah.edu.hn'],
            [
                'rol_id' => $rolAdmin->id,
                'name' => 'Administrador ISC',
                'password' => Hash::make('Admin123*'),
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'editor@unah.edu.hn'],
            [
                'rol_id' => $rolEditor->id,
                'name' => 'Editor ASEIS',
                'password' => Hash::make('Editor123*'),
                'email_verified_at' => now(),
            ]
        );
    }
}
