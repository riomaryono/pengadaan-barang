<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pr_number',
        'sales_order_id',
        'user_id',
        'items',
        'status',
        'notes',
        'approver_id',
        'approved_at',
        'approval_notes',
    ];

    protected $casts = [
        'items' => 'array'
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

     public function purchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->pr_number = 'PR-' . date('Ymd') . '-' . str_pad(static::max('id') + 1, 5, '0', STR_PAD_LEFT);
        });
    }
}