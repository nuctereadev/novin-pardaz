<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    protected $fillable = ['title', 'brief', 'category_label', 'category', 'cover', 'description', 'year', 'duration', 'tag', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public const CATEGORIES = [
        'site' => 'سایت شرکتی',
        'shop' => 'فروشگاه',
        'app' => 'اپلیکیشن',
        'brand' => 'هویت بصری',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
