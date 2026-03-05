<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Comida',
                'icon' => '🍽️',
                'description' => 'Gastos relacionados con alimentación',
                'subcategories' => [
                    ['name' => 'Carnicería', 'icon' => '🥩'],
                    ['name' => 'Verdulería', 'icon' => '🥬'],
                    ['name' => 'Kiosko', 'icon' => '🛒'],
                    ['name' => 'Supermercado', 'icon' => '🏪'],
                    ['name' => 'Restaurante', 'icon' => '🍴'],
                    ['name' => 'Delivery', 'icon' => '🚚'],
                ]
            ],
            [
                'name' => 'Ropa',
                'icon' => '👕',
                'description' => 'Prendas de vestir y complementos',
                'subcategories' => [
                    ['name' => 'Prendas', 'icon' => '👔'],
                    ['name' => 'Accesorios', 'icon' => '⌚'],
                    ['name' => 'Calzado', 'icon' => '👟'],
                ]
            ],
            [
                'name' => 'Artículos de Limpieza',
                'icon' => '🧹',
                'description' => 'Productos de limpieza y higiene del hogar',
                'subcategories' => [
                    ['name' => 'Productos', 'icon' => '🧼'],
                    ['name' => 'Desinfectantes', 'icon' => '💦'],
                    ['name' => 'Papel', 'icon' => '📋'],
                ]
            ],
            [
                'name' => 'Salidas',
                'icon' => '🎉',
                'description' => 'Entretenimiento y diversión',
                'subcategories' => [
                    ['name' => 'Cine', 'icon' => '🎬'],
                    ['name' => 'Eventos', 'icon' => '🎤'],
                    ['name' => 'Viajes', 'icon' => '✈️'],
                    ['name' => 'Entretenimiento', 'icon' => '🎮'],
                ]
            ],
            [
                'name' => 'Bazar',
                'icon' => '🏠',
                'description' => 'Artículos para el hogar',
                'subcategories' => [
                    ['name' => 'Artículos del hogar', 'icon' => '🛋️'],
                    ['name' => 'Decoración', 'icon' => '🖼️'],
                    ['name' => 'Cocina', 'icon' => '🍳'],
                ]
            ],
            [
                'name' => 'Servicios',
                'icon' => '💡',
                'description' => 'Servicios y utilidades',
                'subcategories' => [
                    ['name' => 'Electricidad', 'icon' => '⚡'],
                    ['name' => 'Agua', 'icon' => '💧'],
                    ['name' => 'Internet', 'icon' => '📡'],
                    ['name' => 'Teléfono', 'icon' => '☎️'],
                    ['name' => 'Otros', 'icon' => '📌'],
                ]
            ],
            [
                'name' => 'Mascotas',
                'icon' => '🐾',
                'description' => 'Gastos relacionados con mascotas',
                'subcategories' => [
                    ['name' => 'Alimentos', 'icon' => '🦴'],
                    ['name' => 'Veterinario', 'icon' => '🏥'],
                    ['name' => 'Accesorios', 'icon' => '🎾'],
                    ['name' => 'Higiene', 'icon' => '🛁'],
                ]
            ],
        ];

        foreach ($categories as $categoryData) {
            $subcategories = $categoryData['subcategories'];
            unset($categoryData['subcategories']);
            
            $category = Category::create($categoryData);
            
            foreach ($subcategories as $subcategoryData) {
                $subcategoryData['category_id'] = $category->id;
                Subcategory::create($subcategoryData);
            }
        }
    }
}
