<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PREPARING = 'preparing';
    public const STATUS_AWAITING_CARRIER = 'awaiting_carrier';
    public const STATUS_ASSIGNED_TO_SHIPPER = 'assigned_to_shipper';
    public const STATUS_IN_TRANSIT = 'in_transit';
    public const STATUS_OUT_FOR_DELIVERY = 'out_for_delivery';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_METHOD_COD = 'cod';
    public const PAYMENT_METHOD_BANK_TRANSFER = 'bank_transfer';

    public const PAYMENT_STATUS_COD_PENDING = 'cod_pending';
    public const PAYMENT_STATUS_PENDING_CONFIRMATION = 'pending_confirmation';
    public const PAYMENT_STATUS_PAID = 'paid';
    public const PAYMENT_STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'ma_don_hang',
        'user_id',
        'shipper_id',
        'ten_nguoi_nhan',
        'email_nguoi_nhan',
        'so_dien_thoai_nguoi_nhan',
        'dia_chi_nguoi_nhan',
        'ghi_chu',
        'phuong_thuc_thanh_toan',
        'trang_thai_thanh_toan',
        'trang_thai_don_hang',
        'tong_tien_hang',
        'phi_van_chuyen',
        'tong_thanh_toan',
        'ghi_chu_huy',
        'cancelled_by',
        'cancelled_at',
        'paid_at',
        'delivered_at',
        'customer_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'tong_tien_hang'         => 'decimal:2',
            'phi_van_chuyen'         => 'decimal:2',
            'tong_thanh_toan'        => 'decimal:2',
            'cancelled_at'           => 'datetime',
            'paid_at'                => 'datetime',
            'delivered_at'           => 'datetime',
            'customer_confirmed_at'  => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shipper()
    {
        return $this->belongsTo(User::class, 'shipper_id');
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function paymentTransactions()
    {
        return $this->hasMany(PaymentTransaction::class)->latest();
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'Chờ xử lý',
            self::STATUS_PREPARING => 'Đang chuẩn bị hàng',
            self::STATUS_AWAITING_CARRIER => 'Chờ đơn vị vận chuyển',
            self::STATUS_ASSIGNED_TO_SHIPPER => 'Đã giao cho đơn vị vận chuyển',
            self::STATUS_IN_TRANSIT => 'Đang vận chuyển',
            self::STATUS_OUT_FOR_DELIVERY => 'Đang giao tới địa chỉ bạn',
            self::STATUS_DELIVERED => 'Đã giao',
            self::STATUS_CANCELLED => 'Đã hủy',
        ];
    }

    public static function paymentMethodOptions(): array
    {
        return [
            self::PAYMENT_METHOD_COD => 'Thanh toán khi nhận hàng (COD)',
            self::PAYMENT_METHOD_BANK_TRANSFER => 'Chuyển khoản ngân hàng',
        ];
    }

    public static function paymentStatusOptions(): array
    {
        return [
            self::PAYMENT_STATUS_COD_PENDING => 'Thanh toán khi nhận hàng',
            self::PAYMENT_STATUS_PENDING_CONFIRMATION => 'Chờ xác nhận chuyển khoản',
            self::PAYMENT_STATUS_PAID => 'Đã thanh toán',
            self::PAYMENT_STATUS_CANCELLED => 'Đã hủy',
        ];
    }

    /**
     * Trả về badge CSS class theo trạng thái đơn hàng.
     */
    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            self::STATUS_PENDING => 'bg-yellow-100 text-yellow-800',
            self::STATUS_PREPARING => 'bg-blue-100 text-blue-800',
            self::STATUS_AWAITING_CARRIER => 'bg-indigo-100 text-indigo-800',
            self::STATUS_ASSIGNED_TO_SHIPPER => 'bg-violet-100 text-violet-800',
            self::STATUS_IN_TRANSIT => 'bg-sky-100 text-sky-800',
            self::STATUS_OUT_FOR_DELIVERY => 'bg-orange-100 text-orange-800',
            self::STATUS_DELIVERED => 'bg-emerald-100 text-emerald-800',
            self::STATUS_CANCELLED => 'bg-rose-100 text-rose-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    /**
     * Trả về badge CSS class theo trạng thái thanh toán.
     */
    public static function paymentStatusBadgeClass(string $status): string
    {
        return match ($status) {
            self::PAYMENT_STATUS_PAID => 'bg-emerald-100 text-emerald-800',
            self::PAYMENT_STATUS_PENDING_CONFIRMATION => 'bg-amber-100 text-amber-800',
            self::PAYMENT_STATUS_COD_PENDING => 'bg-blue-100 text-blue-700',
            self::PAYMENT_STATUS_CANCELLED => 'bg-rose-100 text-rose-800',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public function statusLabel(): string
    {
        return self::statusOptions()[$this->trang_thai_don_hang] ?? $this->trang_thai_don_hang;
    }

    public function paymentMethodLabel(): string
    {
        return self::paymentMethodOptions()[$this->phuong_thuc_thanh_toan] ?? $this->phuong_thuc_thanh_toan;
    }

    public function paymentStatusLabel(): string
    {
        return self::paymentStatusOptions()[$this->trang_thai_thanh_toan] ?? $this->trang_thai_thanh_toan;
    }

    public function refundRequests()
    {
        return $this->hasMany(RefundRequest::class);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->trang_thai_don_hang, [
            self::STATUS_PENDING,
            self::STATUS_PREPARING,
        ], true);
    }

    /**
     * Khách có thể yêu cầu hoàn trả khi: chưa shipper nhận, hoặc đang giao tới.
     */
    public function canRequestRefund(): bool
    {
        return in_array($this->trang_thai_don_hang, [
            self::STATUS_PENDING,
            self::STATUS_PREPARING,
            self::STATUS_AWAITING_CARRIER,
            self::STATUS_OUT_FOR_DELIVERY,
            self::STATUS_DELIVERED,
        ], true);
    }

    public function canBeReviewed(): bool
    {
        return $this->trang_thai_don_hang === self::STATUS_DELIVERED;
    }
}
