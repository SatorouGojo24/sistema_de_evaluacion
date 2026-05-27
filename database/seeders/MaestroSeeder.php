<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Maestro;

class MaestroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Maestro::firstOrCreate(
            ['email' => 'viridiana@ejemplo.com'],
            [
                'nombre' => 'Viridiana Maldonado Cortes',
                'telefono' => '5531138825',
                'materia' => 'Ingles',
                'localidad' => 'Neza',
            ]
        );

        Maestro::firstOrCreate(
            ['email' => 'jhonathan@ejemplo.com'],
            [
                'nombre' => 'Jhonathan Solares Sanchez',
                'telefono' => '5532145678',
                'materia' => 'Español',
                'localidad' => 'Estado de Mexico',
            ]
        );
    }
}