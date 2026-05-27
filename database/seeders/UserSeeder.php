<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Busca el usuario por su email y lo crea solo si no existe
        User::firstOrCreate(
            ['email' => 'admin@ejemplo.com'],
            [
                'name' => 'Raul',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
        
        // Lo mismo para el usuario de prueba
        User::firstOrCreate(
            ['email' => 'alumno@ejemplo.com'],
            [
                'name' => 'Alumno de Prueba',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );

        // Nuevo usuario de prueba genérico
        User::firstOrCreate(
            ['email' => 'test@ejemplo.com'],
            [
                'name' => 'Usuario Test',
                'password' => Hash::make('password'), // La contraseña será "password"
                'role' => 'student', // Puedes cambiar el rol a 'admin' o 'teacher' si lo necesitas
            ]
        );
    }
}