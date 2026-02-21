<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarcasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $marcas = [
            ['nombre' => 'LG'],
            ['nombre' => 'Sony'],
            ['nombre' => 'toyota'],
            ['nombre' => 'Nissan'],
            ['nombre' => 'Samsung'],

        ];

        foreach ($marcas as $marca) {
            DB::table('marcas')->insert([
                'nombre' => $marca['nombre'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
