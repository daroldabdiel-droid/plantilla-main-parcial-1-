<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Electrónica'],
            ['nombre' => 'Electrodomésticos'],
            ['nombre' => 'Vehículos'],
            ['nombre' => 'Telefonía'],
        ];

        foreach ($categorias as $categoria) {
            DB::table('categorias')->insert([
                'nombre' => $categoria['nombre'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
