<?php

namespace Database\Seeders;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $restaurants = Restaurant::all();
            foreach ($restaurants as $restaurant) {
            Order::factory()->count(50)->create([
                    'restaurant_id' => $restaurant->id
                ]);
            }
    }
}
