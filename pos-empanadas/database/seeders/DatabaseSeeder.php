<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Client;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        Product::create(['name'=>'Empanada de pollo','price'=>1500,'type'=>'empanada']);
        Product::create(['name'=>'Empanada hawaiana','price'=>1600,'type'=>'empanada']);
        Product::create(['name'=>'Papa mixta','price'=>3000,'type'=>'papa']);
    }
}

