<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $tong_tien_hang = $this->faker->numberBetween(100000, 5000000);
        $phi_van_chuyen = $this->faker->numberBetween(10000, 500000);
        
        return [
            'ma_don_hang' => 'DH' . time() . fake()->numberBetween(1000, 9999),
            'user_id' => User::factory(),
            'shipper_id' => null,
            'ten_nguoi_nhan' => $this->faker->name(),
            'email_nguoi_nhan' => $this->faker->safeEmail(),
            'so_dien_thoai_nguoi_nhan' => $this->faker->numerify('09########'),
            'dia_chi_nguoi_nhan' => $this->faker->address(),
            'ghi_chu' => $this->faker->sentence(),
            'phuong_thuc_thanh_toan' => $this->faker->randomElement(['tien_mat', 'the_tin_dung', 'chuyen_khoan_ngan_hang']),
            'trang_thai_thanh_toan' => $this->faker->randomElement(['chua_thanh_toan', 'da_thanh_toan']),
            'trang_thai_don_hang' => $this->faker->randomElement(['cho_xac_nhan', 'dang_chuan_bi', 'dang_giao', 'da_giao', 'huy']),
            'tong_tien_hang' => $tong_tien_hang,
            'phi_van_chuyen' => $phi_van_chuyen,
            'tong_thanh_toan' => $tong_tien_hang + $phi_van_chuyen,
        ];
    }
}
