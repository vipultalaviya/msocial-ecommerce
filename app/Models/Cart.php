<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'variation_id',
        'product_id',
        'color_id',
        'size_id',
        'price',
        'qty',
    ];

     protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
