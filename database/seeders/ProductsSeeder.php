<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $product1 = new Product();
        $product1->name = 'Undead seekers Mousepad';
        $product1->price = 35.99;
        $product1->description = 'High-quality mousepad with the Undead Seekers logo.';
        $product1->sizes = 'xl, l, m, s';
        $product1->colors = 'black, white';
        $product1->images = ['products/mousepad.webp'];
        $product1->save();

        $product2 = new Product();
        $product2->name = 'UNDEAD SEEKERS hoodie';
        $product2->price = 36.99;
        $product2->description = 'High-quality mousepad with the Undead Seekers logo.';
        $product2->sizes = 'xl, l, m, s';
        $product2->colors = 'black, white';
        $product2->images = ['products/hoodie.webp'];
        $product2->save();

        $product3 = new Product();
        $product3->name = 'UNDEAD SEEKERS big banner';
        $product3->price = 37.99;
        $product3->description = 'High-quality mousepad with the Undead Seekers logo.';
        $product3->sizes = 'xl, l, m, s';
        $product3->colors = 'black, white';
        $product3->images = ['products/banner.webp'];
        $product3->save();

        $product4 = new Product();
        $product4->name = 'UNDEAD sticker combo';
        $product4->price = 38.99;
        $product4->description = 'High-quality mousepad with the Undead Seekers logo.';
        $product4->sizes = 'xl, l, m, s';
        $product4->colors = 'black, white';
        $product4->images = ['products/stickers.webp'];
        $product4->save();
    }
}
