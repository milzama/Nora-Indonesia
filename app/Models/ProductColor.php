<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductColor extends Model
{
    protected $fillable = ['product_id', 'name', 'color_hex', 'image', 'sizes', 'stock'];

    protected $casts = [
        'sizes' => 'array'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
