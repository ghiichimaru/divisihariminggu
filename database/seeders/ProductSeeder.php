<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Jersey', 'slug' => 'jersey', 'description' => 'Jersey running dry-fit untuk balapan dan latihan.'],
            ['name' => 'Celana', 'slug' => 'celana', 'description' => 'Celana lari pendek dan panjang.'],
            ['name' => 'Kaos Kaki', 'slug' => 'kaos-kaki', 'description' => 'Kaos kaki anti-lecet untuk lari.'],
            ['name' => 'Aksesori', 'slug' => 'aksesori', 'description' => 'Perlengkapan pendukung lari.'],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(
                ['slug' => $data['slug']],
                $data,
            );
        }

        $jersey = Category::where('slug', 'jersey')->first();
        $celana = Category::where('slug', 'celana')->first();
        $socks = Category::where('slug', 'kaos-kaki')->first();
        $gear = Category::where('slug', 'aksesori')->first();

        $apparel = ['S', 'M', 'L', 'XL', 'XXL'];
        $shorts = ['S', 'M', 'L', 'XL'];
        $sockSizes = ['S', 'M', 'L'];
        $freeSize = ['Free Size'];

        $products = [
            ['category' => $jersey, 'name' => 'Jersey Running Aero Pro', 'price' => 249000, 'stock' => 20, 'sizes' => $apparel, 'description' => 'Jersey dry-fit ringan dengan panel mesh untuk ventilasi maksimal. Cocok untuk latihan kecepatan dan balapan 5K-21K.'],
            ['category' => $jersey, 'name' => 'Jersey Marathon Race', 'price' => 289000, 'stock' => 15, 'sizes' => $apparel, 'description' => 'Didesain untuk maraton: jahitan datar, anti-chafing, dan saku belakang untuk gel energi.'],
            ['category' => $jersey, 'name' => 'Singlet Race Day', 'price' => 199000, 'stock' => 25, 'sizes' => $apparel, 'description' => 'Singlet tanpa lengan berbahan ribstop ultra-ringan. Pilihan pelari yang ingin bebas gerak.'],
            ['category' => $jersey, 'name' => 'Jersey Trail Explorer', 'price' => 229000, 'stock' => 18, 'sizes' => $apparel, 'description' => 'Jersey lari trail dengan perlindungan UV dan bahan cepat kering untuk medan berat.'],
            ['category' => $celana, 'name' => 'Celana Running 3"', 'price' => 179000, 'stock' => 22, 'sizes' => $shorts, 'description' => 'Celana pendek 3 inci dengan inner brief dan saku kunci di pinggang.'],
            ['category' => $celana, 'name' => 'Celana Training 5"', 'price' => 199000, 'stock' => 16, 'sizes' => $shorts, 'description' => 'Celana lari 5 inci serbaguna, elastis, dengan saku ber-resleting.'],
            ['category' => $celana, 'name' => 'Legging Long Run', 'price' => 249000, 'stock' => 12, 'sizes' => $shorts, 'description' => 'Legging full-length kompresi ringan untuk long run dan cuaca dingin.'],
            ['category' => $socks, 'name' => 'Kaos Kaki Blister Guard', 'price' => 59000, 'stock' => 40, 'sizes' => $sockSizes, 'description' => 'Kaos kaki anti-lecet dengan bantalan di area tumit dan jari kaki.'],
            ['category' => $socks, 'name' => 'Kaos Kaki No Show', 'price' => 49000, 'stock' => 45, 'sizes' => $sockSizes, 'description' => 'Kaos kaki low-cut breathable, nyaman dipakai dengan sepatu lari.'],
            ['category' => $gear, 'name' => 'Topi Run Shield', 'price' => 129000, 'stock' => 20, 'sizes' => $freeSize, 'description' => 'Topi ringan dengan bahan menyerap keringat dan pelindung matahari.'],
            ['category' => $gear, 'name' => 'Botol Soft Flask 250ml', 'price' => 85000, 'stock' => 30, 'sizes' => $freeSize, 'description' => 'Botol lembut fleksibel yang bisa dilipat, praktis untuk lari jarak jauh.'],
            ['category' => $gear, 'name' => 'Belt Running Fit', 'price' => 99000, 'stock' => 28, 'sizes' => $freeSize, 'description' => 'Sabuk lari ringan untuk menyimpan ponsel, kunci, dan gel energi.'],
            ['category' => $gear, 'name' => 'Gel Energi (Box 10)', 'price' => 150000, 'stock' => 35, 'sizes' => $freeSize, 'description' => 'Gel energi rasa lemon-lime untuk menjaga stamina saat balapan panjang.'],
        ];

        foreach ($products as $product) {
            $model = Product::updateOrCreate(
                ['slug' => Str::slug($product['name'])],
                [
                    'category_id' => $product['category']->id,
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'image' => 'https://picsum.photos/seed/'.md5($product['name']).'/600/600',
                    'is_active' => true,
                ],
            );

            $sizeModels = collect($product['sizes'])
                ->map(fn ($name) => Size::firstOrCreate(['name' => $name]))
                ->values();

            $base = intdiv($product['stock'], $sizeModels->count());
            $remainder = $product['stock'] % $sizeModels->count();

            $sync = [];

            foreach ($sizeModels as $index => $sizeModel) {
                $sync[$sizeModel->id] = [
                    'stock' => $base + ($index === 0 ? $remainder : 0),
                ];
            }

            $model->sizes()->sync($sync);
        }
    }
}
