<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'ten_san_pham',
        'bien_the_snapshot',
        'don_gia',
        'so_luong',
        'thanh_tien',
    ];

    protected function casts(): array
    {
        return [
            'bien_the_snapshot' => 'json',
            'don_gia' => 'decimal:2',
            'thanh_tien' => 'decimal:2',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
