<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;

class ElectronicProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les catégories principales
        $categories = [
            'Ordinateurs' => [
                'slug' => 'ordinateurs',
                'summary' => 'Ordinateurs portables et de bureau',
                'is_parent' => 1,
                'status' => 'active'
            ],
            'Accessoires' => [
                'slug' => 'accessoires',
                'summary' => 'Accessoires informatiques et mobiles',
                'is_parent' => 1,
                'status' => 'active'
            ],
            'Jeux Vidéo' => [
                'slug' => 'jeux-video',
                'summary' => 'Consoles et jeux vidéo',
                'is_parent' => 1,
                'status' => 'active'
            ],
            'Smartphones' => [
                'slug' => 'smartphones',
                'summary' => 'Téléphones intelligents et mobiles',
                'is_parent' => 1,
                'status' => 'active'
            ]
        ];

        $createdCategories = [];
        foreach ($categories as $title => $data) {
            $createdCategories[$title] = Category::firstOrCreate(
                ['title' => $title],
                $data
            );
        }

        // Créer les marques
        $brands = [
            'Apple' => ['slug' => 'apple', 'status' => 'active'],
            'Samsung' => ['slug' => 'samsung', 'status' => 'active'],
            'Sony' => ['slug' => 'sony', 'status' => 'active'],
            'Microsoft' => ['slug' => 'microsoft', 'status' => 'active'],
            'Nintendo' => ['slug' => 'nintendo', 'status' => 'active'],
            'Asus' => ['slug' => 'asus', 'status' => 'active'],
            'Dell' => ['slug' => 'dell', 'status' => 'active'],
            'HP' => ['slug' => 'hp', 'status' => 'active'],
            'Logitech' => ['slug' => 'logitech', 'status' => 'active'],
            'Razer' => ['slug' => 'razer', 'status' => 'active']
        ];

        $createdBrands = [];
        foreach ($brands as $title => $data) {
            $createdBrands[$title] = Brand::firstOrCreate(
                ['title' => $title],
                $data
            );
        }

        // Produits électroniques d'exemple
        $products = [
            // Smartphones
            [
                'title' => 'iPhone 14 Pro',
                'summary' => 'Le dernier iPhone avec puce A16 Bionic et appareil photo professionnel',
                'description' => 'L\'iPhone 14 Pro repousse les limites de ce qui est possible sur un smartphone. Avec sa puce A16 Bionic, son appareil photo principal de 48 MP et son écran Super Retina XDR de 6,1 pouces, il offre des performances exceptionnelles.',
                'cat_id' => $createdCategories['Smartphones']->id,
                'brand_id' => $createdBrands['Apple']->id,
                'price' => 4050.00, // 1299 USD ≈ 4050 DT
                'discount' => 10,
                'stock' => 50,
                'is_featured' => 1,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/iphone14pro.jpg',
                'model_number' => 'iPhone 14 Pro',
                'warranty' => '2 ans',
                'power_consumption' => '20W',
                'dimensions' => '147.5 x 71.5 x 7.85 mm',
                'weight' => '206g',
                'color' => 'Or, Argent, Graphite, Violet',
                'connectivity' => '5G, WiFi 6, Bluetooth 5.3',
                'compatibility' => 'iOS 16+, Compatible avec tous les écouteurs Bluetooth, MagSafe'
            ],
            [
                'title' => 'Samsung Galaxy S23 Ultra',
                'summary' => 'Smartphone Android premium avec S Pen et appareil photo 200MP',
                'description' => 'Le Samsung Galaxy S23 Ultra est le smartphone Android le plus avancé avec son S Pen intégré, son appareil photo de 200MP et son écran Dynamic AMOLED 2X de 6,8 pouces.',
                'cat_id' => $createdCategories['Smartphones']->id,
                'brand_id' => $createdBrands['Samsung']->id,
                'price' => 3740.00, // 1199 USD ≈ 3740 DT
                'discount' => 15,
                'stock' => 40,
                'is_featured' => 1,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/samsung-s23-ultra.jpg',
                'model_number' => 'SM-S918B',
                'warranty' => '2 ans',
                'power_consumption' => '25W',
                'dimensions' => '163.4 x 78.1 x 8.9 mm',
                'weight' => '234g',
                'color' => 'Phantom Black, Cream, Green, Lavender',
                'connectivity' => '5G, WiFi 6E, Bluetooth 5.3, NFC',
                'compatibility' => 'Android 13, One UI 5.1, Compatible avec tous les écouteurs Bluetooth'
            ],

            // Ordinateurs
            [
                'title' => 'MacBook Air M2',
                'summary' => 'Ordinateur portable ultra-léger avec puce M2 et 18h d\'autonomie',
                'description' => 'Le MacBook Air avec puce M2 combine performance et portabilité. Avec jusqu\'à 18 heures d\'autonomie et un design ultra-léger, c\'est l\'ordinateur portable parfait pour tous vos projets.',
                'cat_id' => $createdCategories['Ordinateurs']->id,
                'brand_id' => $createdBrands['Apple']->id,
                'price' => 4670.00, // 1499 USD ≈ 4670 DT
                'discount' => 15,
                'stock' => 30,
                'is_featured' => 1,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/macbook-air-m2.jpg',
                'model_number' => 'MacBook Air M2',
                'warranty' => '3 ans',
                'power_consumption' => '30W',
                'dimensions' => '304.1 x 215 x 11.3 mm',
                'weight' => '1.24 kg',
                'color' => 'Argent, Or, Gris sidéral, Minuit',
                'connectivity' => 'WiFi 6, Bluetooth 5.3, 2 ports Thunderbolt 4',
                'compatibility' => 'macOS Ventura, Compatible avec tous les périphériques Apple'
            ],
            [
                'title' => 'Dell XPS 13 Plus',
                'summary' => 'Ultrabook premium avec processeur Intel 13e génération et écran OLED',
                'description' => 'Le Dell XPS 13 Plus est un ultrabook premium avec un design minimaliste, un processeur Intel 13e génération et un écran OLED de 13,4 pouces pour une expérience visuelle exceptionnelle.',
                'cat_id' => $createdCategories['Ordinateurs']->id,
                'brand_id' => $createdBrands['Dell']->id,
                'price' => 5290.00, // 1699 USD ≈ 5290 DT
                'discount' => 20,
                'stock' => 25,
                'is_featured' => 0,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/dell-xps-13-plus.jpg',
                'model_number' => 'XPS 13 Plus 9320',
                'warranty' => '3 ans',
                'power_consumption' => '45W',
                'dimensions' => '295.4 x 199.4 x 14.8 mm',
                'weight' => '1.16 kg',
                'color' => 'Platine, Noir',
                'connectivity' => 'WiFi 6E, Bluetooth 5.2, 2 ports Thunderbolt 4, USB-C',
                'compatibility' => 'Windows 11, Compatible avec tous les périphériques USB-C'
            ],

            // Accessoires
            [
                'title' => 'AirPods Pro 2',
                'summary' => 'Écouteurs sans fil avec réduction de bruit active et audio spatial',
                'description' => 'Les AirPods Pro 2 offrent une expérience audio immersive avec réduction de bruit active, audio spatial et jusqu\'à 6 heures d\'écoute avec une seule charge.',
                'cat_id' => $createdCategories['Accessoires']->id,
                'brand_id' => $createdBrands['Apple']->id,
                'price' => 930.00, // 299 USD ≈ 930 DT
                'discount' => 5,
                'stock' => 100,
                'is_featured' => 0,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/airpods-pro-2.jpg',
                'model_number' => 'AirPods Pro 2',
                'warranty' => '1 an',
                'power_consumption' => '5W',
                'dimensions' => '30.9 x 18.0 x 19.5 mm',
                'weight' => '5.3g par écouteur',
                'color' => 'Blanc',
                'connectivity' => 'Bluetooth 5.3, MagSafe',
                'compatibility' => 'iOS 12.2+, macOS 10.14.4+, watchOS 5.2+'
            ],
            [
                'title' => 'Logitech MX Master 3S',
                'summary' => 'Souris sans fil premium avec capteur 8000 DPI et 7 boutons programmables',
                'description' => 'La Logitech MX Master 3S est une souris sans fil premium avec un capteur 8000 DPI, 7 boutons programmables et une autonomie de 70 jours pour une productivité maximale.',
                'cat_id' => $createdCategories['Accessoires']->id,
                'brand_id' => $createdBrands['Logitech']->id,
                'price' => 310.00, // 99 USD ≈ 310 DT
                'discount' => 10,
                'stock' => 75,
                'is_featured' => 0,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/logitech-mx-master-3s.jpg',
                'model_number' => 'MX Master 3S',
                'warranty' => '2 ans',
                'power_consumption' => '2W',
                'dimensions' => '124.9 x 84.3 x 51 mm',
                'weight' => '141g',
                'color' => 'Gris pâle, Noir',
                'connectivity' => 'Bluetooth 5.0, Logi Bolt USB',
                'compatibility' => 'Windows 10+, macOS 10.15+, Linux, Chrome OS'
            ],
            [
                'title' => 'Razer BlackWidow V3 Pro',
                'summary' => 'Clavier mécanique sans fil avec switches Razer Green et RGB Chroma',
                'description' => 'Le Razer BlackWidow V3 Pro est un clavier mécanique sans fil avec des switches Razer Green, un éclairage RGB Chroma et une autonomie de 200 heures pour les joueurs exigeants.',
                'cat_id' => $createdCategories['Accessoires']->id,
                'brand_id' => $createdBrands['Razer']->id,
                'price' => 715.00, // 229 USD ≈ 715 DT
                'discount' => 15,
                'stock' => 50,
                'is_featured' => 1,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/razer-blackwidow-v3-pro.jpg',
                'model_number' => 'BlackWidow V3 Pro',
                'warranty' => '2 ans',
                'power_consumption' => '3W',
                'dimensions' => '440 x 170 x 40 mm',
                'weight' => '1.1 kg',
                'color' => 'Noir',
                'connectivity' => 'Bluetooth 5.0, 2.4GHz Wireless, USB-C',
                'compatibility' => 'Windows 10+, macOS 10.15+, PS4, PS5, Xbox One, Xbox Series X/S'
            ],

            // Jeux Vidéo
            [
                'title' => 'Nintendo Switch OLED',
                'summary' => 'Console de jeux hybride avec écran OLED de 7 pouces et stockage 64GB',
                'description' => 'La Nintendo Switch OLED offre une expérience de jeu portable et sur TV avec son écran OLED de 7 pouces, son stockage de 64GB et ses Joy-Con détachables pour des parties en solo ou multijoueur.',
                'cat_id' => $createdCategories['Jeux Vidéo']->id,
                'brand_id' => $createdBrands['Nintendo']->id,
                'price' => 1090.00, // 349 USD ≈ 1090 DT
                'discount' => 0,
                'stock' => 60,
                'is_featured' => 1,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/nintendo-switch-oled.jpg',
                'model_number' => 'HAC-001(-01)',
                'warranty' => '2 ans',
                'power_consumption' => '18W',
                'dimensions' => '102 x 239 x 13.9 mm',
                'weight' => '420g',
                'color' => 'Blanc, Noir',
                'connectivity' => 'WiFi 5, Bluetooth 4.1, USB-C, HDMI',
                'compatibility' => 'Jeux Nintendo Switch, Compatible avec tous les accessoires Switch'
            ],
            [
                'title' => 'PlayStation 5',
                'summary' => 'Console de nouvelle génération avec SSD ultra-rapide et ray tracing',
                'description' => 'La PlayStation 5 révolutionne le gaming avec son SSD ultra-rapide, son support du ray tracing et ses contrôleurs DualSense haptiques pour une immersion totale dans vos jeux.',
                'cat_id' => $createdCategories['Jeux Vidéo']->id,
                'brand_id' => $createdBrands['Sony']->id,
                'price' => 1555.00, // 499 USD ≈ 1555 DT
                'discount' => 0,
                'stock' => 30,
                'is_featured' => 1,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/playstation-5.jpg',
                'model_number' => 'CFI-1000A',
                'warranty' => '2 ans',
                'power_consumption' => '350W',
                'dimensions' => '390 x 104 x 260 mm',
                'weight' => '4.5 kg',
                'color' => 'Blanc, Noir',
                'connectivity' => 'WiFi 6, Bluetooth 5.1, Ethernet, HDMI 2.1, USB-A, USB-C',
                'compatibility' => 'Jeux PS5, PS4, Blu-ray 4K, Compatible avec tous les accessoires PS4/PS5'
            ],
            [
                'title' => 'Xbox Series X',
                'summary' => 'Console Xbox de nouvelle génération avec 4K 120fps et Game Pass',
                'description' => 'L\'Xbox Series X offre des performances de nouvelle génération avec 4K à 120fps, un SSD ultra-rapide et l\'accès à Xbox Game Pass pour des centaines de jeux.',
                'cat_id' => $createdCategories['Jeux Vidéo']->id,
                'brand_id' => $createdBrands['Microsoft']->id,
                'price' => 1555.00, // 499 USD ≈ 1555 DT
                'discount' => 0,
                'stock' => 35,
                'is_featured' => 1,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/xbox-series-x.jpg',
                'model_number' => 'Xbox Series X',
                'warranty' => '2 ans',
                'power_consumption' => '315W',
                'dimensions' => '151 x 151 x 301 mm',
                'weight' => '4.45 kg',
                'color' => 'Noir',
                'connectivity' => 'WiFi 6, Bluetooth 5.1, Ethernet, HDMI 2.1, USB-A, USB-C',
                'compatibility' => 'Jeux Xbox Series X, Xbox One, Compatible avec tous les accessoires Xbox'
            ],

            // Tablettes et autres
            [
                'title' => 'iPad Air 5',
                'summary' => 'Tablette polyvalente avec puce M1 et écran Liquid Retina de 10,9 pouces',
                'description' => 'L\'iPad Air 5 combine la puissance de la puce M1 avec un design élégant et un écran Liquid Retina de 10,9 pouces pour tous vos projets créatifs et professionnels.',
                'cat_id' => $createdCategories['Électronique']->id,
                'brand_id' => $createdBrands['Apple']->id,
                'price' => 2180.00, // 699 USD ≈ 2180 DT
                'discount' => 10,
                'stock' => 45,
                'is_featured' => 0,
                'status' => 'active',
                'condition' => 'new',
                'photo' => '/images/ipad-air-5.jpg',
                'model_number' => 'iPad Air 5',
                'warranty' => '2 ans',
                'power_consumption' => '20W',
                'dimensions' => '247.6 x 178.5 x 6.1 mm',
                'weight' => '461g',
                'color' => 'Bleu, Rose, Violet, Étoile, Argent, Gris sidéral',
                'connectivity' => 'WiFi 6, Bluetooth 5.0, USB-C, Compatible 5G (modèle cellulaire)',
                'compatibility' => 'iPadOS 15+, Compatible avec Apple Pencil 2, Magic Keyboard, Smart Keyboard Folio'
            ]
        ];

        foreach ($products as $productData) {
            $productData['slug'] = Str::slug($productData['title']);
            
            // Vérifier si le produit existe déjà
            $existingProduct = Product::where('slug', $productData['slug'])->first();
            if (!$existingProduct) {
                Product::create($productData);
            }
        }

        $this->command->info('Produits électroniques ajoutés avec succès!');
        $this->command->info('Catégories créées: ' . implode(', ', array_keys($createdCategories)));
        $this->command->info('Marques créées: ' . implode(', ', array_keys($createdBrands)));
        $this->command->info('Produits créés: ' . count($products));
    }
}
