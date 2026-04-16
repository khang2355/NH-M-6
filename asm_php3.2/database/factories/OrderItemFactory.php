<?php

namespace Database\Factories;

use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $don_gia = $this->faker->numberBetween(50000, 2000000);
        $so_luong = $this->faker->numberBetween(1, 10);
        
        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'product_variant_id' => ProductVariant::factory(),
            'ten_san_pham' => $this->faker->words(3, true),
            'bien_the_snapshot' => \json_encode(['color' => $this->faker->colorName(), 'size' => $this->faker->randomElement(['S', 'M', 'L', 'XL'])]),
            'don_gia' => $don_gia,
            'so_luong' => $so_luong,
            'thanh_tien' => $don_gia * $so_luong,
        ];
    }
}
