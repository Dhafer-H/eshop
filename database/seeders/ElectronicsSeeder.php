<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class ElectronicsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ensure core brands exist
        $brands = [
            ['title' => 'Apple', 'slug' => 'apple'],
            ['title' => 'Samsung', 'slug' => 'samsung'],
            ['title' => 'Dell', 'slug' => 'dell'],
            ['title' => 'HP', 'slug' => 'hp'],
            ['title' => 'Google', 'slug' => 'google'],
        ];

        $brandIdsBySlug = [];
        foreach ($brands as $brandData) {
            $brand = Brand::firstOrCreate(
                ['slug' => $brandData['slug']],
                ['title' => $brandData['title'], 'status' => 'active']
            );
            $brandIdsBySlug[$brandData['slug']] = $brand->id;
        }

        // Create Electronics parent category
        $electronics = Category::firstOrCreate(
            ['slug' => 'electronics'],
            [
                'title' => 'Electronics',
                'summary' => 'Electronic devices and accessories',
                'photo' => 'https://images.unsplash.com/photo-1518779578993-ec3579fee39f?w=1200',
                'is_parent' => 1,
                'status' => 'active',
            ]
        );

        // Subcategories
        $laptops = Category::firstOrCreate(
            ['slug' => 'laptops'],
            [
                'title' => 'Laptops',
                'summary' => 'Notebooks and ultrabooks',
                'photo' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=1200',
                'is_parent' => 0,
                'parent_id' => $electronics->id,
                'status' => 'active',
            ]
        );

        $smartphones = Category::firstOrCreate(
            ['slug' => 'smartphones'],
            [
                'title' => 'Smartphones',
                'summary' => 'iOS and Android phones',
                'photo' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=1200',
                'is_parent' => 0,
                'parent_id' => $electronics->id,
                'status' => 'active',
            ]
        );

        // Helper to make unique slug per products table
        $makeUniqueSlug = function (string $title): string {
            $base = Str::slug($title);
            $slug = $base;
            $i = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i;
                $i++;
            }
            return $slug;
        };

        // Seed example laptop products
        $laptopProducts = [
            [
                'title' => 'Apple MacBook Air M2',
                'brand_slug' => 'apple',
                'price' => 1199.00,
                'stock' => 15,
                'condition' => 'new',
                'is_featured' => true,
                'photos' => [
                    'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=1200',
                    'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1200',
                ],
                'summary' => 'Thin and light laptop with Apple M2 chip',
                'description' => 'MacBook Air with M2 delivers exceptional performance and all-day battery life in a fanless design.'
            ],
            [
                'title' => 'Dell XPS 13',
                'brand_slug' => 'dell',
                'price' => 1049.00,
                'stock' => 12,
                'condition' => 'new',
                'is_featured' => false,
                'photos' => [
                    'https://images.unsplash.com/photo-1518779578993-ec3579fee39f?w=1200',
                ],
                'summary' => 'Premium 13-inch ultrabook with InfinityEdge display',
                'description' => 'Dell XPS 13 features 11th/12th Gen Intel processors and a stunning display in a compact chassis.'
            ],
            [
                'title' => 'HP Spectre x360',
                'brand_slug' => 'hp',
                'price' => 1299.00,
                'stock' => 8,
                'condition' => 'new',
                'is_featured' => false,
                'photos' => [
                    'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1200',
                ],
                'summary' => 'Convertible 2-in-1 laptop with premium build',
                'description' => 'The Spectre x360 offers flexibility with 360-degree hinge and strong performance for work and creativity.'
            ],
        ];

        foreach ($laptopProducts as $lp) {
            Product::firstOrCreate(
                ['slug' => $makeUniqueSlug($lp['title'])],
                [
                    'title' => $lp['title'],
                    'summary' => $lp['summary'],
                    'description' => $lp['description'],
                    'cat_id' => $electronics->id,
                    'child_cat_id' => $laptops->id,
                    'price' => $lp['price'],
                    'brand_id' => $brandIdsBySlug[$lp['brand_slug']] ?? null,
                    'discount' => 0,
                    'status' => 'active',
                    'photo' => implode(',', $lp['photos']),
                    'size' => null,
                    'stock' => $lp['stock'],
                    'is_featured' => $lp['is_featured'],
                    'condition' => $lp['condition'],
                ]
            );
        }

        // Seed example smartphone products
        $phoneProducts = [
            [
                'title' => 'Apple iPhone 14',
                'brand_slug' => 'apple',
                'price' => 799.00,
                'stock' => 30,
                'condition' => 'hot',
                'is_featured' => true,
                'photos' => [
                    'https://images.unsplash.com/photo-1603899122775-1f7b6f5d7d68?w=1200',
                ],
                'summary' => 'Powerful smartphone with advanced dual-camera system',
                'description' => 'iPhone 14 provides excellent performance, battery life, and camera quality with iOS ecosystem.'
            ],
            [
                'title' => 'Samsung Galaxy S23',
                'brand_slug' => 'samsung',
                'price' => 749.00,
                'stock' => 25,
                'condition' => 'new',
                'is_featured' => true,
                'photos' => [
                    'https://images.unsplash.com/photo-1606318315620-1ee3c6f4c1f9?w=1200',
                ],
                'summary' => 'Flagship Android phone with stunning display',
                'description' => 'Galaxy S23 offers top-tier performance, great cameras, and vibrant AMOLED display.'
            ],
            [
                'title' => 'Google Pixel 7',
                'brand_slug' => 'google',
                'price' => 599.00,
                'stock' => 20,
                'condition' => 'new',
                'is_featured' => false,
                'photos' => [
                    'https://images.unsplash.com/photo-1555617117-08fb1b4d51e0?w=1200',
                ],
                'summary' => 'Clean Android experience with excellent camera',
                'description' => 'Pixel 7 delivers exceptional photography and smooth Android experience with timely updates.'
            ],
        ];

        foreach ($phoneProducts as $pp) {
            Product::firstOrCreate(
                ['slug' => $makeUniqueSlug($pp['title'])],
                [
                    'title' => $pp['title'],
                    'summary' => $pp['summary'],
                    'description' => $pp['description'],
                    'cat_id' => $electronics->id,
                    'child_cat_id' => $smartphones->id,
                    'price' => $pp['price'],
                    'brand_id' => $brandIdsBySlug[$pp['brand_slug']] ?? null,
                    'discount' => 0,
                    'status' => 'active',
                    'photo' => implode(',', $pp['photos']),
                    'size' => null,
                    'stock' => $pp['stock'],
                    'is_featured' => $pp['is_featured'],
                    'condition' => $pp['condition'],
                ]
            );
        }
    }
}


