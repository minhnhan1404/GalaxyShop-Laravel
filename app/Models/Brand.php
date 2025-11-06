<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    // Một Thương hiệu có nhiều Sản phẩm (One-to-Many)
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
