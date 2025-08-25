<?php

namespace Database\Factories; // ✅ Must have this

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

class RestaurantFactory extends Factory
{
    protected $model = Restaurant::class;

    public function definition()
    {
        return [
            'name' => $this->faker->company,
            'location' => $this->faker->city,
        ];
    }
}
