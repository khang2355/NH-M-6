<?php

namespace Database\Factories;

use App\Models\OrderStatusHistory;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderStatusHistoryFactory extends Factory
{
    protected $model = OrderStatusHistory::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'tu_trang_thai' => $this->faker->randomElement(['cho_xac_nhan', 'dang_chuan_bi', 'dang_giao', 'da_giao', null]),
            'den_trang_thai' => $this->faker->randomElement(['cho_xac_nhan', 'dang_chuan_bi', 'dang_giao', 'da_giao', 'huy']),
            'hanh_dong' => $this->faker->words(2, true),
            'ghi_chu' => $this->faker->sentence(),
            'changed_by' => User::factory(),
        ];
    }
}
