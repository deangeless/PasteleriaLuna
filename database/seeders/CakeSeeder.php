<?php

namespace Database\Seeders;

use App\Models\Cake;
use Illuminate\Database\Seeder;

class CakeSeeder extends Seeder
{
    public function run(): void
    {
        Cake::create([
            'name' => 'Pastel de chocolate',
            'description' => 'Bizcocho de chocolate con relleno de ganache y cobertura de chocolate.',
            'price' => 350.00,
            'image_path' => null,
            'is_available' => true,
        ]);

        Cake::create([
            'name' => 'Pastel de tres leches',
            'description' => 'Pastel esponjoso bañado en mezcla de tres leches y decorado con crema.',
            'price' => 420.00,
            'image_path' => null,
            'is_available' => true,
        ]);

        Cake::create([
            'name' => 'Pastel de fresa',
            'description' => 'Bizcocho de vainilla con relleno de crema y fresas naturales.',
            'price' => 380.00,
            'image_path' => null,
            'is_available' => true,
        ]);

        Cake::create([
            'name' => 'Pastel de zanahoria',
            'description' => 'Pastel de zanahoria con nueces y cobertura de queso crema.',
            'price' => 400.00,
            'image_path' => null,
            'is_available' => false,
        ]);

        Cake::create([
            'name' => 'Cheesecake de frutos rojos',
            'description' => 'Tarta de queso cremosa con base de galleta y cubierta de frutos rojos.',
            'price' => 450.00,
            'image_path' => null,
            'is_available' => false,
        ]);
    }
}