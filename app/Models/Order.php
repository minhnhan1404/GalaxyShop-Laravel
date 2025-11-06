<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * THÊM ĐOẠN NÀY VÀO:
     * Các trường được phép gán hàng loạt (Mass Assignable).
     */
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'total_amount',
        'status',
        'payment_method',
        // 'note', // <-- Bỏ comment dòng này nếu bạn đã thêm cột 'note' vào CSDL
    ];

    // Một Đơn hàng thuộc về một User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Một Đơn hàng có nhiều OrderItem
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
