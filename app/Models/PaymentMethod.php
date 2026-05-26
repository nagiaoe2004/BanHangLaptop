<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    public const TYPE_COD = 'cod';

    public const TYPE_BANK_TRANSFER = 'bank_transfer';

    protected $fillable = [
        'name',
        'code',
        'type',
        'description',
        'qr_image_path',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
