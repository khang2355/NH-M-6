<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefundRequest extends Model
{
    protected $fillable = [
        'order_id', 'user_id', 'shipper_id',
        'ly_do_loai', 'ly_do', 'trang_thai',
        'processed_by', 'processed_at', 'ghi_chu_admin',
        'da_hoan_tien', 'hoan_tien_at',
    ];

    protected function casts(): array
    {
        return [
            'processed_at'  => 'datetime',
            'hoan_tien_at'  => 'datetime',
            'da_hoan_tien'  => 'boolean',
        ];
    }

    const REASON_LABELS = [
        'customer_refused' => '🚫 Khách từ chối nhận',
        'not_received'     => '📦 Không nhận được hàng',
        'wrong_item'       => '❌ Sai hàng',
        'damaged'          => '💔 Hàng hỏng',
        'other'            => '📝 Lý do khác',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shipper()
    {
        return $this->belongsTo(User::class, 'shipper_id');
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function isPending(): bool
    {
        return $this->trang_thai === 'pending';
    }

    public function lyDoLabel(): string
    {
        return self::REASON_LABELS[$this->ly_do_loai] ?? $this->ly_do_loai;
    }
}
