<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Fierjy Mayva',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('1234567'),
        ]);

        $catFisiologi = Category::create([
            'name' => 'Fisiologi Respirasi',
            'slug' => 'fisiologi-respirasi',
        ]);

        $catPatologi = Category::create([
            'name' => 'Asma & Asap Rokok',
            'slug' => 'asma-asap-rokok',
        ]);

        $catStory = Category::create([
            'name' => 'Storybook Interactive AR',
            'slug' => 'storybook-ar',
        ]);

        Item::create([
            'category_id' => $catFisiologi->id,
            'title'       => 'Alveolus & Pertukaran O2-CO2',
            'description' => 'Visualisasi 3D proses difusi oksigen ke kapiler darah di dalam alveolus.',
            'stock'       => 1,
            'price'       => 0,
        ]);

        Item::create([
            'category_id' => $catFisiologi->id,
            'title'       => 'Laboratorium Respirasi 360°',
            'description' => 'Lingkungan 360 derajat lab futuristik dengan model paru-paru holografik.',
            'stock'       => 1,
            'price'       => 0,
        ]);

        Item::create([
            'category_id' => $catPatologi->id,
            'title'       => 'Penyempitan Bronkus (Asma)',
            'description' => 'Simulasi 3D inflamasi dan penyempitan saluran napas saat pemicu asma muncul.',
            'stock'       => 1,
            'price'       => 0,
        ]);

        Item::create([
            'category_id' => $catPatologi->id,
            'title'       => 'Dampak Asap Rokok Pasif',
            'description' => 'Efek partikel nikotin dan karbon monoksida terhadap silia dan aliran darah.',
            'stock'       => 1,
            'price'       => 0,
        ]);

        Item::create([
            'category_id' => $catStory->id,
            'title'       => 'Chapter 1: Alena, Nina & Dimas',
            'description' => 'AR Marker halaman buku B5 mengenai bahaya asap rokok di area publik.',
            'stock'       => 1,
            'price'       => 0,
        ]);
    }
}