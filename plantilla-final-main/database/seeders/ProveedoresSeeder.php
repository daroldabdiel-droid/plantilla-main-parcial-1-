<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProveedoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $proveedores = [
            [
                'nombre' => 'Marcatoyota S.A',
                'telefono' => '+34 912 345 678',
                'email' => 'contact@toyota.com',
                'direccion' => 'Calle Principal 123, Japon',
            ],
            [
                'nombre' => 'Global Electronics Inc',
                'telefono' => '+1 555 123 4567',
                'email' => 'sales@globalelectronics.com',
                'direccion' => '456 Market Street, San Francisco, USA',
            ],
            [
                'nombre' => 'telefonia Sansung S.A.',
                'telefono' => '+55 11 3000-0000',
                'email' => 'info@samsung.com.br',
                'direccion' => 'Avenida Paulista 1000, São Paulo, Brasil',
            ],
            [
                'nombre' => 'Japon Nissan Co., Ltd.',
                'telefono' => '+86 10 5000 5000',
                'email' => 'business@NissanJapon.cn',
                'direccion' => 'Chaoyang District, Tokio, Japon',
            ],
        ];

        foreach ($proveedores as $proveedor) {
            DB::table('proveedores')->insert([
                'nombre' => $proveedor['nombre'],
                'telefono' => $proveedor['telefono'],
                'email' => $proveedor['email'],
                'direccion' => $proveedor['direccion'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
