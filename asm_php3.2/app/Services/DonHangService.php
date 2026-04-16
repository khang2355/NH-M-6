<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DonHangService
{
    public function taoDonHangTuGio(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $cart = Cart::with(['items.variant.product'])->firstOrCreate(['user_id' => $user->id]);

            if ($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'gio_hang' => 'Gio hang dang trong.',
                ]);
            }

            $tongTienHang = 0;
            foreach ($cart->items as $item) {
                if (! $item->variant || ! $item->variant->product) {
                    throw ValidationException::withMessages([
                        'gio_hang' => 'Co san pham khong con ton tai trong gio hang.',
                    ]);
                }

                if ($item->so_luong > $item->variant->so_luong) {
                    throw ValidationException::withMessages([
                        'gio_hang' => 'So luong ton kho cua '.$item->variant->product->ten.' khong du.',
                    ]);
                }

                $tongTienHang += $item->so_luong * $item->variant->gia_thanh_toan($item->variant->product);
            }

            $paymentStatus = $data['phuong_thuc_thanh_toan'] === Order::PAYMENT_METHOD_BANK_TRANSFER
                ? Order::PAYMENT_STATUS_PENDING_CONFIRMATION
                : Order::PAYMENT_STATUS_COD_PENDING;

            $order = Order::create([
                'ma_don_hang' => $this->taoMaDonHang(),
                'user_id' => $user->id,
                'ten_nguoi_nhan' => $data['ten_nguoi_nhan'],
                'email_nguoi_nhan' => $data['email_nguoi_nhan'],
                'so_dien_thoai_nguoi_nhan' => $data['so_dien_thoai_nguoi_nhan'],
                'dia_chi_nguoi_nhan' => $data['dia_chi_nguoi_nhan'],
                'ghi_chu' => $data['ghi_chu'] ?? null,
                'phuong_thuc_thanh_toan' => $data['phuong_thuc_thanh_toan'],
                'trang_thai_thanh_toan' => $paymentStatus,
                'trang_thai_don_hang' => Order::STATUS_PENDING,
                'tong_tien_hang' => $tongTienHang,
                'phi_van_chuyen' => 0,
                'tong_thanh_toan' => $tongTienHang,
            ]);

            foreach ($cart->items as $item) {
                $variant = $item->variant;
                $product = $variant->product;
                $donGia = $variant->gia_thanh_toan($product);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'ten_san_pham' => $product->ten,
                    'bien_the_snapshot' => $variant->gia_tri_bien_the,
                    'don_gia' => $donGia,
                    'so_luong' => $item->so_luong,
                    'thanh_tien' => $donGia * $item->so_luong,
                ]);

                $variant->decrement('so_luong', $item->so_luong);
            }

            $order->paymentTransactions()->create([
                'ma_giao_dich' => $data['ma_giao_dich'] ?? null,
                'phuong_thuc' => $order->phuong_thuc_thanh_toan,
                'so_tien' => $order->tong_thanh_toan,
                'trang_thai' => $order->trang_thai_thanh_toan,
                'ghi_chu' => $data['ghi_chu_thanh_toan'] ?? null,
            ]);

            $this->ghiLichSuTrangThai($order, null, Order::STATUS_PENDING, $user, 'Tao don hang', 'Don hang duoc tao tu gio hang.');

            $cart->items()->delete();

            return $order->load(['items.product', 'statusHistories', 'paymentTransactions']);
        });
    }

    public function capNhatTrangThai(Order $order, string $toStatus, ?User $actor, string $action, ?string $note = null): Order
    {
        return DB::transaction(function () use ($order, $toStatus, $actor, $action, $note) {
            $fromStatus = $order->trang_thai_don_hang;

            if (in_array($order->trang_thai_don_hang, [
                Order::STATUS_ASSIGNED_TO_SHIPPER,
                Order::STATUS_IN_TRANSIT,
                Order::STATUS_OUT_FOR_DELIVERY,
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ], true)) {
                throw ValidationException::withMessages([
                    'trang_thai_don_hang' => 'Admin khong the can thiep cac buoc giao hang sau khi da giao cho nhan vien.',
                ]);
            }

            // Allow transitioning from Pending to Preparing
            if ($order->trang_thai_don_hang === Order::STATUS_PENDING && $toStatus !== Order::STATUS_PREPARING) {
                throw ValidationException::withMessages([
                    'trang_thai_don_hang' => 'Tu trang thái Chờ xử lý chỉ có thể chuyển sang Đang chuẩn bị hàng.',
                ]);
            }

            $order->trang_thai_don_hang = $toStatus;
            if ($toStatus === Order::STATUS_DELIVERED) {
                $order->delivered_at = now();
                if ($order->phuong_thuc_thanh_toan === Order::PAYMENT_METHOD_COD && $order->trang_thai_thanh_toan !== Order::PAYMENT_STATUS_PAID) {
                    $order->trang_thai_thanh_toan = Order::PAYMENT_STATUS_PAID;
                    $order->paid_at = now();
                    $order->paymentTransactions()->create([
                        'phuong_thuc' => $order->phuong_thuc_thanh_toan,
                        'so_tien' => $order->tong_thanh_toan,
                        'trang_thai' => Order::PAYMENT_STATUS_PAID,
                        'ghi_chu' => 'Thu tien COD khi giao hang thanh cong.',
                        'confirmed_by' => $actor?->id,
                        'confirmed_at' => now(),
                    ]);
                }
            }
            $order->save();

            $this->ghiLichSuTrangThai($order, $fromStatus, $toStatus, $actor, $action, $note);

            return $order->fresh(['items.product', 'shipper', 'statusHistories', 'paymentTransactions']);
        });
    }

    public function xacNhanThanhToan(Order $order, User $admin, ?string $maGiaoDich = null, ?string $ghiChu = null): Order
    {
        if ($order->trang_thai_don_hang === Order::STATUS_CANCELLED) {
            throw ValidationException::withMessages([
                'payment' => 'Don hang da huy nen khong the xac nhan thanh toan.',
            ]);
        }

        if ($order->phuong_thuc_thanh_toan !== Order::PAYMENT_METHOD_BANK_TRANSFER) {
            throw ValidationException::withMessages([
                'payment' => 'Chi xac nhan thu cong cho don chuyen khoan.',
            ]);
        }

        if ($order->trang_thai_thanh_toan !== Order::PAYMENT_STATUS_PENDING_CONFIRMATION) {
            throw ValidationException::withMessages([
                'payment' => 'Don hang nay khong o trang thai cho xac nhan thanh toan.',
            ]);
        }

        return DB::transaction(function () use ($order, $admin, $maGiaoDich, $ghiChu) {
            $order->update([
                'trang_thai_thanh_toan' => Order::PAYMENT_STATUS_PAID,
                'paid_at' => now(),
            ]);

            $payment = $order->paymentTransactions()->latest()->first();
            if ($payment) {
                $payment->update([
                    'ma_giao_dich' => $maGiaoDich ?: $payment->ma_giao_dich,
                    'trang_thai' => Order::PAYMENT_STATUS_PAID,
                    'ghi_chu' => $ghiChu ?: $payment->ghi_chu,
                    'confirmed_by' => $admin->id,
                    'confirmed_at' => now(),
                ]);
            } else {
                $order->paymentTransactions()->create([
                    'ma_giao_dich' => $maGiaoDich,
                    'phuong_thuc' => $order->phuong_thuc_thanh_toan,
                    'so_tien' => $order->tong_thanh_toan,
                    'trang_thai' => Order::PAYMENT_STATUS_PAID,
                    'ghi_chu' => $ghiChu,
                    'confirmed_by' => $admin->id,
                    'confirmed_at' => now(),
                ]);
            }

            $this->ghiLichSuTrangThai(
                $order,
                $order->trang_thai_don_hang,
                $order->trang_thai_don_hang,
                $admin,
                'Xac nhan thanh toan',
                'Thanh toan da duoc admin xac nhan.'
            );

            return $order->fresh(['paymentTransactions', 'statusHistories']);
        });
    }

    public function huyDonHang(Order $order, ?User $actor, ?string $reason = null): Order
    {
        if (! $order->canBeCancelled()) {
            throw ValidationException::withMessages([
                'order' => 'Don hang khong the huy o trang thai hien tai.',
            ]);
        }

        return DB::transaction(function () use ($order, $actor, $reason) {
            foreach ($order->items()->with('variant')->get() as $item) {
                if ($item->variant) {
                    $item->variant->increment('so_luong', $item->so_luong);
                }
            }

            $fromStatus = $order->trang_thai_don_hang;
            $order->update([
                'trang_thai_don_hang' => Order::STATUS_CANCELLED,
                'trang_thai_thanh_toan' => Order::PAYMENT_STATUS_CANCELLED,
                'ghi_chu_huy' => $reason,
                'cancelled_by' => $actor?->id,
                'cancelled_at' => now(),
            ]);

            $payment = $order->paymentTransactions()->latest()->first();
            if ($payment) {
                $payment->update([
                    'trang_thai' => Order::PAYMENT_STATUS_CANCELLED,
                    'ghi_chu' => $reason ?: $payment->ghi_chu,
                    'confirmed_by' => $actor?->id,
                    'confirmed_at' => now(),
                ]);
            }

            $this->ghiLichSuTrangThai($order, $fromStatus, Order::STATUS_CANCELLED, $actor, 'Huy don hang', $reason);

            return $order->fresh(['items.product', 'statusHistories', 'paymentTransactions']);
        });
    }

    public function ganShipper(Order $order, User $shipper, ?User $actor = null): Order
    {
        if (! $shipper->isShipper()) {
            throw ValidationException::withMessages([
                'shipper_id' => 'Tai khoan duoc chon khong phai nhan vien giao hang.',
            ]);
        }

        if ($order->trang_thai_don_hang !== Order::STATUS_AWAITING_CARRIER) {
            throw ValidationException::withMessages([
                'order' => 'Chi co the gan nhan vien khi don dang cho don vi van chuyen.',
            ]);
        }

        $order->shipper()->associate($shipper);
        $order->save();

        return $this->capNhatTrangThai(
            $order->fresh(),
            Order::STATUS_ASSIGNED_TO_SHIPPER,
            $actor ?? $shipper,
            'Gan nhan vien giao hang',
            'Don hang da duoc giao cho nhan vien '.$shipper->name.'.'
        );
    }

    public function capNhatTrangThaiGiaoHang(Order $order, User $shipper, string $toStatus): Order
    {
        if ((int) $order->shipper_id !== (int) $shipper->id) {
            throw ValidationException::withMessages([
                'order' => 'Bạn không phụ trách đơn hàng này.',
            ]);
        }

        $transitions = [
            Order::STATUS_ASSIGNED_TO_SHIPPER => Order::STATUS_IN_TRANSIT,
            Order::STATUS_IN_TRANSIT          => Order::STATUS_OUT_FOR_DELIVERY,
            Order::STATUS_OUT_FOR_DELIVERY    => Order::STATUS_DELIVERED,
        ];

        $allowed = $transitions[$order->trang_thai_don_hang] ?? null;
        if ($allowed === null || $toStatus !== $allowed) {
            throw ValidationException::withMessages([
                'trang_thai' => 'Chuyển trạng thái giao hàng không hợp lệ.',
            ]);
        }

        return DB::transaction(function () use ($order, $shipper, $toStatus) {
            $fromStatus = $order->trang_thai_don_hang;
            $order->trang_thai_don_hang = $toStatus;

            // Khi giao thành công → đơn hàng luôn chuyển sang đã thanh toán
            if ($toStatus === Order::STATUS_DELIVERED) {
                $order->delivered_at = now();

                if ($order->trang_thai_thanh_toan !== Order::PAYMENT_STATUS_PAID) {
                    $order->trang_thai_thanh_toan = Order::PAYMENT_STATUS_PAID;
                    $order->paid_at = now();

                    // Tạo bản ghi thanh toán
                    $order->paymentTransactions()->create([
                        'phuong_thuc'  => $order->phuong_thuc_thanh_toan,
                        'so_tien'      => $order->tong_thanh_toan,
                        'trang_thai'   => Order::PAYMENT_STATUS_PAID,
                        'ghi_chu'      => $order->phuong_thuc_thanh_toan === Order::PAYMENT_METHOD_COD
                            ? 'Thu tiền COD khi giao hàng thành công.'
                            : 'Hoàn tất thanh toán chuyển khoản khi giao hàng thành công.',
                        'confirmed_by' => $shipper->id,
                        'confirmed_at' => now(),
                    ]);
                }
            }

            $order->save();

            $this->ghiLichSuTrangThai(
                $order,
                $fromStatus,
                $toStatus,
                $shipper,
                'Shipper cập nhật giao hàng',
                null
            );

            return $order->fresh(['items', 'shipper', 'statusHistories', 'paymentTransactions']);
        });
    }

    private function ghiLichSuTrangThai(Order $order, ?string $from, string $to, ?User $actor, string $action, ?string $note): void
    {
        $order->statusHistories()->create([
            'tu_trang_thai' => $from,
            'den_trang_thai' => $to,
            'hanh_dong' => $action,
            'ghi_chu' => $note,
            'changed_by' => $actor?->id,
        ]);
    }

    private function taoMaDonHang(): string
    {
        return 'DH'.now()->format('YmdHis').Str::upper(Str::random(4));
    }
}
