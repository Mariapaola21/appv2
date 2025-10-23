<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MetodoPago;

class MetodoPagoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $metodosPago = [
            [
                'nombre' => 'Efectivo',
                'descripcion' => 'Pago en efectivo al momento de la compra',
                'activo' => true,
            ],
            [
                'nombre' => 'Tarjeta de Crédito',
                'descripcion' => 'Pago con tarjeta de crédito',
                'activo' => true,
            ],
            [
                'nombre' => 'Tarjeta Débito',
                'descripcion' => 'Pago con tarjeta de débito',
                'activo' => true,
            ],
            [
                'nombre' => 'Transferencia Bancaria',
                'descripcion' => 'Pago mediante transferencia bancaria',
                'activo' => true,
            ],
            [
                'nombre' => 'PSE',
                'descripcion' => 'Pago seguro en línea (PSE)',
                'activo' => true,
            ],
            [
                'nombre' => 'Nequi',
                'descripcion' => 'Pago mediante billetera digital Nequi',
                'activo' => true,
            ],
            [
                'nombre' => 'Daviplata',
                'descripcion' => 'Pago mediante billetera digital Daviplata',
                'activo' => true,
            ],
        ];

        foreach ($metodosPago as $metodo) {
            MetodoPago::create($metodo);
        }
    }
}