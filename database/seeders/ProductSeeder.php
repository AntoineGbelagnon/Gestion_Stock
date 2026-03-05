<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Électronique', 'slug' => 'electronique', 'description' => 'Produits électroniques'],
            ['name' => 'Vêtements', 'slug' => 'vetements', 'description' => 'Vêtements et accessoires'],
            ['name' => 'Alimentation', 'slug' => 'alimentation', 'description' => 'Produits alimentaires'],
            ['name' => 'Maison', 'slug' => 'maison', 'description' => 'Articles pour la maison'],
            ['name' => 'Loisirs', 'slug' => 'loisirs', 'description' => 'Articles de loisirs'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }

        // Create suppliers
        $suppliers = [
            [
                'name' => 'Fournisseur A',
                'email' => 'contact@fournisseur-a.com',
                'phone' => '+33123456789',
                'address' => '123 Rue de Paris',
                'city' => 'Paris',
            ],
            [
                'name' => 'Fournisseur B',
                'email' => 'contact@fournisseur-b.com',
                'phone' => '+33987654321',
                'address' => '456 Rue de Lyon',
                'city' => 'Lyon',
            ],
            [
                'name' => 'Fournisseur C',
                'email' => 'contact@fournisseur-c.com',
                'phone' => '+33456789123',
                'address' => '789 Rue de Marseille',
                'city' => 'Marseille',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['email' => $supplier['email']], $supplier);
        }

        // Create sample products
        $electroniqueCat = Category::where('slug', 'electronique')->first();
        $vetementsCat = Category::where('slug', 'vetements')->first();
        $alimentationCat = Category::where('slug', 'alimentation')->first();
        
        $supplier1 = Supplier::first();

        $products = [
            [
                'name' => 'Souris sans fil',
                'reference' => 'SOURIS-001',
                'description' => 'Souris sans fil 2.4GHz',
                'category_id' => $electroniqueCat?->id,
                'supplier_id' => $supplier1?->id,
                'purchase_price' => 8.50,
                'sale_price' => 15.99,
                'stock_quantity' => 50,
                'stock_min' => 10,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'Clavier mécanique',
                'reference' => 'CLAVIER-001',
                'description' => 'Clavier mécanique RGB',
                'category_id' => $electroniqueCat?->id,
                'supplier_id' => $supplier1?->id,
                'purchase_price' => 45.00,
                'sale_price' => 79.99,
                'stock_quantity' => 25,
                'stock_min' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'T-shirt coton',
                'reference' => 'TSHIRT-001',
                'description' => 'T-shirt 100% coton',
                'category_id' => $vetementsCat?->id,
                'supplier_id' => $supplier1?->id,
                'purchase_price' => 5.00,
                'sale_price' => 12.99,
                'stock_quantity' => 100,
                'stock_min' => 20,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'Café moulu',
                'reference' => 'CAFE-001',
                'description' => 'Café moulu 500g',
                'category_id' => $alimentationCat?->id,
                'supplier_id' => $supplier1?->id,
                'purchase_price' => 3.50,
                'sale_price' => 7.99,
                'stock_quantity' => 200,
                'stock_min' => 50,
                'unit' => 'kg',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['reference' => $product['reference']], $product);
        }
    }
}
