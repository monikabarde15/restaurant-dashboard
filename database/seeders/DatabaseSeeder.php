<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\Order;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
     public function run()
    {
        Restaurant::factory(5)->create()->each(function($restaurant){
            Order::factory(10)->create([
                'restaurant_id' => $restaurant->id
            ]);
        });
    }
}
