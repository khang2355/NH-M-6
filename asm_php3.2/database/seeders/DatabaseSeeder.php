<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\RefundRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use \Illuminate\Database\Console\Seeds\WithoutModelEvents;

    public function run(): void
    {
        // ── 1. TÀI KHOẢN CỐ ĐỊNH ─────────────────────────────────────
        $admin = User::updateOrCreate(['email' => 'admin@gmail.com'], [
            'name'         => 'Admin',
            'role'         => 'admin',
            'so_dien_thoai'=> '0900000001',
            'password'     => Hash::make('12345678'),
        ]);
        $shipper = User::updateOrCreate(['email' => 'shipper@gmail.com'], [
            'name'         => 'Shipper Demo',
            'role'         => 'shipper',
            'so_dien_thoai'=> '0900000002',
            'password'     => Hash::make('12345678'),
        ]);
        $user = User::updateOrCreate(['email' => 'user@gmail.com'], [
            'name'         => 'Nguyễn Văn A',
            'role'         => 'user',
            'so_dien_thoai'=> '0900000003',
            'password'     => Hash::make('12345678'),
        ]);

        // Thêm 5 khách hàng phụ
        $extraUsers = User::factory(5)->create(['role' => 'user']);

        // ── 2. DANH MỤC ──────────────────────────────────────────────
        $danhMucs = \App\Models\Category::factory()->count(5)->sequence(
            ['ten' => 'Áo thun', 'mo_ta' => 'Các loại áo thun thời trang'],
            ['ten' => 'Quần jean', 'mo_ta' => 'Quần jean nam nữ các loại'],
            ['ten' => 'Váy đầm', 'mo_ta' => 'Váy đầm thời trang nữ'],
            ['ten' => 'Giày dép', 'mo_ta' => 'Giày dép thời trang'],
            ['ten' => 'Phụ kiện', 'mo_ta' => 'Túi xách, ví, thắt lưng'],
        )->create();

        // ── 3. LOẠI BIẾN THỂ ─────────────────────────────────────────
        $loaiBienThe = collect([
            \App\Models\VariantType::firstOrCreate(['ten' => 'Kích cỡ']),
            \App\Models\VariantType::firstOrCreate(['ten' => 'Màu sắc']),
        ]);
        foreach ($danhMucs as $dm) {
            $dm->variantTypes()->syncWithoutDetaching($loaiBienThe->pluck('id'));
        }

        // ── 4. SẢN PHẨM + BIẾN THỂ + ẢNH ────────────────────────────
        $sizes  = ['S', 'M', 'L', 'XL', 'XXL'];
        $colors = ['Đen', 'Trắng', 'Đỏ', 'Xanh navy', 'Xám', 'Be', 'Nâu'];
        $productImages = [
            'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400',
            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400',
            'https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=400',
            'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=400',
            'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400',
        ];

        $allVariants = collect();

        foreach ($danhMucs as $dm) {
            $products = \App\Models\Product::factory(6)->create(['category_id' => $dm->id]);
            foreach ($products as $product) {
                for ($i = 0; $i < 3; $i++) {
                    $variant = \App\Models\ProductVariant::create([
                        'product_id'       => $product->id,
                        'gia_tri_bien_the' => json_encode([
                            'Màu sắc' => $colors[array_rand($colors)],
                            'Kích cỡ' => $sizes[array_rand($sizes)],
                        ]),
                        'so_luong' => fake()->numberBetween(50, 300),
                        'gia_ban'  => fake()->numberBetween(100000, 800000),
                        'gia_sale' => fake()->boolean(40) ? fake()->numberBetween(80000, 500000) : null,
                    ]);

                    // Ảnh thực từ Unsplash (lưu URL trực tiếp)
                    \App\Models\ProductVariantImage::create([
                        'product_variant_id' => $variant->id,
                        'hinh_anh'           => $productImages[array_rand($productImages)],
                    ]);

                    $allVariants->push($variant);
                }
            }
        }

        // ── 5. BANNER ────────────────────────────────────────────────
        $bannerImages = [
            'https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=1200',
            'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1200',
            'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1200',
        ];
        foreach ($bannerImages as $i => $img) {
            \App\Models\Banner::firstOrCreate(['hinh_anh' => $img], [
                'vi_tri' => $i + 1,
            ]);
        }

        // ── 6. CONTACTS ──────────────────────────────────────────────
        \App\Models\Contact::factory(10)->create();

        // ── 7. GIỎ HÀNG cho user cố định ────────────────────────────
        $cart = \App\Models\Cart::firstOrCreate(['user_id' => $user->id]);
        foreach ($allVariants->random(3) as $v) {
            \App\Models\CartItem::updateOrCreate(
                ['cart_id' => $cart->id, 'product_variant_id' => $v->id],
                ['so_luong' => fake()->numberBetween(1, 3)]
            );
        }

        // ── 8. ĐƠN HÀNG ──────────────────────────────────────────────
        $allUsers = collect([$user])->merge($extraUsers);

        $statusCycle = [
            Order::STATUS_PENDING,
            Order::STATUS_PREPARING,
            Order::STATUS_AWAITING_CARRIER,
            Order::STATUS_ASSIGNED_TO_SHIPPER,
            Order::STATUS_IN_TRANSIT,
            Order::STATUS_OUT_FOR_DELIVERY,
            Order::STATUS_DELIVERED,
            Order::STATUS_CANCELLED,
        ];

        foreach ($allUsers as $u) {
            foreach (range(1, 3) as $j) {
                $status = $statusCycle[array_rand($statusCycle)];
                $payMethod = fake()->randomElement([
                    Order::PAYMENT_METHOD_COD,
                    Order::PAYMENT_METHOD_BANK_TRANSFER,
                ]);
                $payStatus = match($status) {
                    Order::STATUS_DELIVERED    => Order::PAYMENT_STATUS_PAID,
                    Order::STATUS_CANCELLED    => Order::PAYMENT_STATUS_CANCELLED,
                    default => $payMethod === Order::PAYMENT_METHOD_COD
                        ? Order::PAYMENT_STATUS_COD_PENDING
                        : Order::PAYMENT_STATUS_PENDING_CONFIRMATION,
                };

                $tong = fake()->numberBetween(300000, 3000000);
                $order = Order::create([
                    'ma_don_hang'              => 'DH' . now()->format('YmdHis') . Str::upper(Str::random(4)),
                    'user_id'                  => $u->id,
                    'shipper_id'               => in_array($status, [
                        Order::STATUS_ASSIGNED_TO_SHIPPER,
                        Order::STATUS_IN_TRANSIT,
                        Order::STATUS_OUT_FOR_DELIVERY,
                        Order::STATUS_DELIVERED,
                    ]) ? $shipper->id : null,
                    'ten_nguoi_nhan'           => $u->name,
                    'email_nguoi_nhan'         => $u->email,
                    'so_dien_thoai_nguoi_nhan' => $u->so_dien_thoai ?? '0900000099',
                    'dia_chi_nguoi_nhan'       => fake()->address(),
                    'phuong_thuc_thanh_toan'   => $payMethod,
                    'trang_thai_thanh_toan'    => $payStatus,
                    'trang_thai_don_hang'      => $status,
                    'tong_tien_hang'           => $tong,
                    'phi_van_chuyen'           => 0,
                    'tong_thanh_toan'          => $tong,
                    'delivered_at'             => $status === Order::STATUS_DELIVERED ? now()->subDays(rand(1,5)) : null,
                ]);

                // Items
                $pickedVariants = $allVariants->random(rand(1, 3));
                foreach ($pickedVariants as $v) {
                    $donGia = $v->product->gia_sale ?? $v->product->gia_ban;
                    $sl = rand(1, 3);
                    \App\Models\OrderItem::create([
                        'order_id'           => $order->id,
                        'product_id'         => $v->product_id,
                        'product_variant_id' => $v->id,
                        'ten_san_pham'       => $v->product->ten,
                        'bien_the_snapshot'  => $v->gia_tri_bien_the,
                        'don_gia'            => $donGia,
                        'so_luong'           => $sl,
                        'thanh_tien'         => $donGia * $sl,
                    ]);
                }

                // Status history
                \App\Models\OrderStatusHistory::create([
                    'order_id'       => $order->id,
                    'tu_trang_thai'  => null,
                    'den_trang_thai' => Order::STATUS_PENDING,
                    'hanh_dong'      => 'Tạo đơn hàng',
                    'changed_by'     => $u->id,
                ]);
                if ($status !== Order::STATUS_PENDING) {
                    \App\Models\OrderStatusHistory::create([
                        'order_id'       => $order->id,
                        'tu_trang_thai'  => Order::STATUS_PENDING,
                        'den_trang_thai' => $status,
                        'hanh_dong'      => 'Cập nhật trạng thái',
                        'changed_by'     => $admin->id,
                    ]);
                }

                // Payment transaction
                \App\Models\PaymentTransaction::create([
                    'order_id'    => $order->id,
                    'phuong_thuc' => $payMethod,
                    'so_tien'     => $tong,
                    'trang_thai'  => $payStatus,
                    'ghi_chu'     => null,
                ]);
            }
        }

        // ── 9. 1 ĐƠN MẪU cho user@gmail.com (đầy đủ trạng thái) ─────
        $demoOrder = Order::create([
            'ma_don_hang'              => 'DEMO-PENDING-001',
            'user_id'                  => $user->id,
            'ten_nguoi_nhan'           => 'Nguyễn Văn A',
            'email_nguoi_nhan'         => 'user@gmail.com',
            'so_dien_thoai_nguoi_nhan' => '0900000003',
            'dia_chi_nguoi_nhan'       => '123 Nguyễn Trãi, Q1, TP.HCM',
            'phuong_thuc_thanh_toan'   => Order::PAYMENT_METHOD_COD,
            'trang_thai_thanh_toan'    => Order::PAYMENT_STATUS_COD_PENDING,
            'trang_thai_don_hang'      => Order::STATUS_PREPARING,
            'tong_tien_hang'           => 450000,
            'phi_van_chuyen'           => 0,
            'tong_thanh_toan'          => 450000,
        ]);
        $v = $allVariants->random();
        \App\Models\OrderItem::create([
            'order_id'           => $demoOrder->id,
            'product_id'         => $v->product_id,
            'product_variant_id' => $v->id,
            'ten_san_pham'       => $v->product->ten,
            'bien_the_snapshot'  => $v->gia_tri_bien_the,
            'don_gia'            => 450000,
            'so_luong'           => 1,
            'thanh_tien'         => 450000,
        ]);
        \App\Models\OrderStatusHistory::create([
            'order_id' => $demoOrder->id,
            'den_trang_thai' => Order::STATUS_PENDING,
            'hanh_dong' => 'Tạo đơn',
            'changed_by' => $user->id,
        ]);
        \App\Models\OrderStatusHistory::create([
            'order_id' => $demoOrder->id,
            'tu_trang_thai' => Order::STATUS_PENDING,
            'den_trang_thai' => Order::STATUS_PREPARING,
            'hanh_dong' => 'Admin xử lý',
            'changed_by' => $admin->id,
        ]);

        // ── 10. REFUND REQUESTS ──────────────────────────────────────
        $deliveredOrders = Order::where('trang_thai_don_hang', Order::STATUS_DELIVERED)->limit(3)->get();
        foreach ($deliveredOrders as $ord) {
            RefundRequest::create([
                'order_id'   => $ord->id,
                'user_id'    => $ord->user_id,
                'shipper_id' => null,
                'ly_do_loai' => 'wrong_item',
                'ly_do'      => 'Nhận được hàng nhưng sai màu sắc so với đơn đặt.',
                'trang_thai' => fake()->randomElement(['pending', 'processed']),
                'processed_by' => fake()->boolean(50) ? $admin->id : null,
                'processed_at' => fake()->boolean(50) ? now()->subDays(1) : null,
                'da_hoan_tien' => fake()->boolean(30),
            ]);
        }
    }
}
