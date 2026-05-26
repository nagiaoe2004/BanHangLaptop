<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_code',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'payment_method',
        'approval_status',
        'total_amount',
        'ordered_at',
    ];

    public const APPROVAL_PENDING = 'pending';

    public const APPROVAL_APPROVED = 'approved';

    public const APPROVAL_REJECTED = 'rejected';

    public function isWebOrder(): bool
    {
        return str_starts_with((string) $this->invoice_code, 'WEB-');
    }

    protected $casts = ['ordered_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method', 'code');
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        if ($this->relationLoaded('paymentMethod') && $this->paymentMethod) {
            return $this->paymentMethod->name;
        }

        if ($this->payment_method === 'cod') {
            return 'Thanh toán khi nhận hàng (COD)';
        }

        return strtoupper((string) ($this->payment_method ?: 'N/A'));
    }
}
