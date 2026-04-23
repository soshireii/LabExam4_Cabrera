<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'rice_name' => 'Jasmine Rice',
                'category' => 'Premium',
                'price' => 65.00,
                'stock' => 100,
            ],
            [
                'rice_name' => 'Dinorado Rice',
                'category' => 'Premium',
                'price' => 60.00,
                'stock' => 100,
            ],
            [
                'rice_name' => 'Sinandomeng Rice',
                'category' => 'Regular',
                'price' => 50.00,
                'stock' => 100,
            ],
            [
                'rice_name' => 'Brown Rice',
                'category' => 'Health',
                'price' => 70.00,
                'stock' => 100,
            ],
        ];

        Menu::insert($menus);
    }
}