<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'order_item_id' => OrderItem::factory(),
            'product_id' => Product::factory(),
            'user_id' => User::factory(),
            'so_sao' => $this->faker->numberBetween(1, 5),
            'binh_luan' => $this->faker->paragraph(),
            'is_visible' => $this->faker->boolean(80),
            'reviewed_at' => $this->faker->dateTimeBetween('-1 month'),
        ];
    }
}
