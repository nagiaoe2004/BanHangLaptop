<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Warranty extends Model
{
    protected $fillable = [
        'invoice_item_id',
        'assigned_employee_id',
        'issue_description',
        'status',
        'warranty_date',
        'return_date',
    ];

    protected $casts = [
        'warranty_date' => 'date',
        'return_date' => 'date',
    ];

    public function invoiceItem(): BelongsTo
    {
        return $this->belongsTo(InvoiceItem::class);
    }

    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }
}
