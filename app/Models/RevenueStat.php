<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RevenueStat extends Model
{
    protected $fillable = [
        'product_id',
        'stat_date',
        'sold_quantity',
        'revenue_amount',
        'profit_amount',
    ];

    protected $casts = ['stat_date' => 'date'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
