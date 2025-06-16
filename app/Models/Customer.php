<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'npwp',
        'address',
        'status'
    ];

    // Ensure this scope exists
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class);
    }
}