<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Invoice; // Pastikan sudah import model Invoice
use Illuminate\Database\Eloquent\SoftDeletes;

class DeliveryOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'do_number',
        'sales_order_id',
        'user_id',
        'delivery_date',
        'driver_name',
        'vehicle_number',
        'items',
        'status',
        'warehouse_status',
        'prepared_at',
        'shipped_at',
        'delivered_at'
    ];

    protected $casts = [
        'items' => 'array',
        'delivery_date' => 'date'
    ];


public function invoice()
{
    return $this->hasOne(Invoice::class);
}


    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePending($query)
    {
        return $query->where('warehouse_status', 'pending');
    }

    public function scopePrepared($query)
    {
        return $query->where('warehouse_status', 'prepared');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->do_number = 'DO-' . date('Ymd') . '-' . str_pad(static::max('id') + 1, 5, '0', STR_PAD_LEFT);
        });
    }
}