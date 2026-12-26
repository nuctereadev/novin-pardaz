<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['title', 'description', 'price', 'price_unit', 'features', 'flag', 'is_hot', 'is_active', 'sort_order'];

    protected $casts = ['features' => 'array', 'is_hot' => 'boolean', 'is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
