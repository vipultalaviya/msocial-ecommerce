<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    const ACTIVE = 1, INACTIVE = 2;

    protected $fillable = [
        'category_id',
        'name',
        'hsn_code',
        'slug',
        'weight',
        'description',
        'chart',
        'meta_keyword',
        'meta_description',
        'status',
        'cod', // Cash on Delivery
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * scope
     */

    public function scopeActive($query)
    {
        return $query->whereStatus(self::ACTIVE);
    }

    public function scopeInActive($query)
    {
        return $query->whereStatus(self::INACTIVE);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class,'product_size')->withPivot(['price', 'qty']);
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class,'color_product')->withPivot(['price', 'qty']);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
