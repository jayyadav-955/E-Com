<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = ['name', 'sku', 'price'];
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }
    public function cartItems()
    {
        return $this->hasMany(CartItems::class, 'product_id');
    }
}
