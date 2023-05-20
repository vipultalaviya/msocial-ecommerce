<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Size extends Model
{
    use HasFactory, SoftDeletes;

    const ACTIVE = 1, INACTIVE = 2;

    protected $fillable = [
        'name','status',
    ];

    /**
     * scope
     */

    public function scopeActive($query)
    {
        return $query->where('sizes.status', self::ACTIVE);
    }

    public function scopeInActive($query)
    {
        return $query->where('sizes.status', self::INACTIVE);
    }
}
