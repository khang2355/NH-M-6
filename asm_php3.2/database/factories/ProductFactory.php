<?php
namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $techNames = [
            'Laptop Dell XPS 15', 'MacBook Pro M2 14-inch', 'Bàn phím cơ Keychron K8', 'Chuột Logitech MX Master 3',
            'Màn hình LG UltraGear 27"', 'Tai nghe Sony WH-1000XM5', 'Apple Watch Series 8', 'Điện thoại iPhone 14 Pro Max',
            'Samsung Galaxy S23 Ultra', 'Tai nghe AirPods Pro 2', 'Bảng vẽ Wacom Intuos', 'Máy tính bảng iPad Air 5',
            'Loa Bluetooth Marshall Stanmore II', 'Sạc dự phòng Anker 20000mAh', 'Chuột Razer DeathAdder V2'
        ];
        $idx = $this->faker->numberBetween(0, count($techNames) - 1);
        $name = $techNames[$idx] . ' ' . $this->faker->regexify('[A-Z0-9]{3,4}');

        $gia_ban = $this->faker->randomElement([590000, 1200000, 2500000, 5000000, 15000000, 25000000, 350000, 890000]);
        $gia_nhap = $gia_ban * 0.7;
        $gia_sale = $this->faker->boolean(40) ? $gia_ban * 0.8 : $gia_ban;

        return [
            'ten' => $name,
            'mo_ta' => 'Sản phẩm chính hãng với nhiều tính năng vượt trội. Thiết kế hiện đại, độ bền cao, bảo hành 12 tháng. Phù hợp cho mọi nhu cầu sử dụng hàng ngày và chuyên nghiệp đồ họa, chơi game.',
            'category_id' => 1, // sẽ cập nhật trong seeder
            'gia_nhap' => $gia_nhap,
            'gia_ban' => $gia_ban,
            'gia_sale' => $gia_sale,
        ];
    }
}
