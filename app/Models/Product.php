<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Thêm đoạn này vào:
     * Các thuộc tính được phép gán hàng loạt.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'old_price',
        'stock_quantity',
        'image',
        'category_id',
        'brand_id',
    ];


    // --- Giữ nguyên các relationship của bạn ---

    // Một Sản phẩm thuộc về một Danh mục (Inverse One-to-Many)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Một Sản phẩm thuộc về một Thương hiệu
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
