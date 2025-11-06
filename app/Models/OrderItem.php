<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * THÊM ĐOẠN NÀY VÀO:
     * Các trường được phép gán hàng loạt (Mass Assignable).
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    // Một OrderItem thuộc về một Đơn hàng
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Một OrderItem tương ứng với một Sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
