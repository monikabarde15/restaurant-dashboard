<?php 
namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition()
    {
        return [
            'restaurant_id' => 1, // overridden in seeder
            'amount' => $this->faker->numberBetween(100, 1000),
            'order_hour' => $this->faker->numberBetween(9, 23),
        ];
    }
}
