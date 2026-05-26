<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorefrontSetting extends Model
{
    protected $fillable = [
        'homepage_banner_path',
        'hero_side_image_path',
        'featured_section_title',
        'featured_category_id',
        'price_tabs',
    ];

    protected $casts = [
        'price_tabs' => 'array',
    ];

    public static function current(): self
    {
        return static::query()->first()
            ?? static::query()->create([
                'homepage_banner_path' => null,
                'hero_side_image_path' => null,
                'featured_section_title' => 'HỌC TẬP - VĂN PHÒNG',
                'featured_category_id' => null,
                'price_tabs' => null,
            ]);
    }
}
