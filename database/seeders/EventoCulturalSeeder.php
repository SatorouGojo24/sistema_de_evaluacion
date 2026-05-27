<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventoCulturalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('eventos_culturales')->insert([
            [
                'name' => 'Día de Muertos',
                'slug' => 'dia-de-muertos',
                'description' => 'Descripción del Día de Muertos.',
                'date' => '2025-11-02',
                'image_path' => 'dia_de_muertos.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Navidad',
                'slug' => 'navidad',
                'description' => 'Descripción del evento de Navidad.',
                'date' => '2025-12-24',
                'image_path' => 'navidad.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '15 de septiembre',
                'slug' => '15-de-septiembre',
                'description' => 'Descripción del evento de Independencia de México.',
                'date' => '2025-09-15',
                'image_path' => '15_de_septiembre.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Año Nuevo',
                'slug' => 'ano-nuevo',
                'description' => 'Descripción del evento de Año Nuevo.',
                'date' => '2025-12-31',
                'image_path' => 'ano_nuevo.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}