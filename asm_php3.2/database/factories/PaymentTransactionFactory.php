<?php

namespace Database\Factories;

use App\Models\PaymentTransaction;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentTransactionFactory extends Factory
{
    protected $model = PaymentTransaction::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'ma_giao_dich' => $this->faker->uuid(),
            'phuong_thuc' => $this->faker->randomElement(['tien_mat', 'the_tin_dung', 'chuyen_khoan_ngan_hang']),
            'so_tien' => $this->faker->numberBetween(100000, 5000000),
            'trang_thai' => $this->faker->randomElement(['dang_xu_ly', 'thanh_cong', 'that_bai']),
            'ghi_chu' => $this->faker->sentence(),
            'confirmed_by' => User::factory(),
        ];
    }
}
