<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = ['full_name', 'address', 'phone', 'position'];

    public function warranties(): HasMany
    {
        return $this->hasMany(Warranty::class, 'assigned_employee_id');
    }
}
