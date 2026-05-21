<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'category_id', 'description', 'price', 
        'old_price', 'image', 'is_new', 'is_active', 'stock'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}