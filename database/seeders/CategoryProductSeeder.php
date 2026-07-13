<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;

class CategoryProductSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Product::truncate();
        Category::where('type', 'products')->delete();
        Schema::enableForeignKeyConstraints();

        $data = [
            'Teknoloji' => [
                'Telefon' => [
                    ['name' => 'HoltPhone Ultra', 'price' => 45000, 'desc' => 'Yapay zeka işlemcili, 120Hz ekranlı premium akıllı telefon.'],
                    ['name' => 'HoltPhone Lite', 'price' => 25000, 'desc' => 'Fiyat performans odaklı, yüksek pil kapasiteli akıllı telefon.']
                ],
                'Bilgisayar' => [
                    ['name' => 'HoltBook Pro', 'price' => 75000, 'desc' => 'M3 işlemcili, ultra ince alüminyum gövdeli profesyonel dizüstü bilgisayar.'],
                    ['name' => 'HoltBook Air', 'price' => 50000, 'desc' => 'Hafif, taşınabilir ve günlük kullanım için ideal dizüstü bilgisayar.']
                ],
                'Akıllı Saat' => [
                    ['name' => 'HoltWatch Active', 'price' => 8500, 'desc' => 'Sağlık ve spor takibi yapan, AMOLED ekranlı akıllı saat.'],
                    ['name' => 'HoltWatch Elite', 'price' => 15000, 'desc' => 'Titanyum kasa, safir camlı klasik görünümlü akıllı saat.']
                ]
            ],
            'Giyim' => [
                'Üst Giyim' => [
                    ['name' => 'Oversize Pamuklu Tişört', 'price' => 750, 'desc' => '%100 organik pamuklu, konforlu kesim tişört.'],
                    ['name' => 'Premium Kaşmir Kazak', 'price' => 3200, 'desc' => 'Soğuk günler için yumuşacık kaşmir iplikten örülmüş kazak.']
                ],
                'Alt Giyim' => [
                    ['name' => 'Slim Fit Denim Pantolon', 'price' => 1250, 'desc' => 'Likralı, esnek yapıda modern kesim kot pantolon.'],
                    ['name' => 'Rahat Kesim Kargo Pantolon', 'price' => 1400, 'desc' => 'Çok cepli, dayanıklı gabardin kumaş pantolon.']
                ],
                'Aksesuar' => [
                    ['name' => 'Deri Kartlık Cüzdan', 'price' => 850, 'desc' => 'Hakiki deriden el yapımı minimalist kartlık.'],
                    ['name' => 'Polarize Güneş Gözlüğü', 'price' => 2200, 'desc' => 'UV400 korumalı, hafif kemik çerçeveli şık gözlük.']
                ]
            ],
            'Ev & Yaşam' => [
                'Mobilya' => [
                    ['name' => 'Minimalist Ahşap Çalışma Masası', 'price' => 4800, 'desc' => 'Doğal meşe ağacından üretilmiş çalışma masası.'],
                    ['name' => 'Ergonomik Ofis Koltuğu', 'price' => 3500, 'desc' => 'Bel destekli, nefes alan fileli çalışma koltuğu.']
                ],
                'Aydınlatma' => [
                    ['name' => 'Retro Metal Lambader', 'price' => 1750, 'desc' => 'Ayarlanabilir gövdeli, vintage tasarımlı ayaklı lamba.'],
                    ['name' => 'Dokunmatik Akıllı Gece Lambası', 'price' => 950, 'desc' => 'RGB renk seçenekli ve parlaklık ayarlı başucu lambası.']
                ],
                'Dekorasyon' => [
                    ['name' => 'Seramik El Yapımı Vazo', 'price' => 600, 'desc' => 'Eskitme detaylı, şık dekoratif çiçek vazosu.'],
                    ['name' => 'Bohem Tarzı Duvar Makromesi', 'price' => 450, 'desc' => 'El emeği, odaya sıcaklık katan örgü duvar dekoru.']
                ]
            ]
        ];

        foreach ($data as $mainCatName => $subCats) {
            $mainCat = Category::create([
                'name' => $mainCatName,
                'type' => 'products',
                'parent_id' => null
            ]);

            foreach ($subCats as $subCatName => $products) {
                $subCat = Category::create([
                    'name' => $subCatName,
                    'type' => 'products',
                    'parent_id' => $mainCat->id
                ]);

                foreach ($products as $p) {
                    Product::create([
                        'name' => $p['name'],
                        'price' => $p['price'],
                        'description' => $p['desc'],
                        'category' => $mainCatName,
                        'subcategory' => $subCatName,
                        'image_path' => null,
                        'width' => rand(10, 100),
                        'height' => rand(10, 100),
                        'is_campaign' => (rand(0, 1) === 1),
                        'discount_rate' => rand(10, 40)
                    ]);
                }
            }
        }
    }
}
