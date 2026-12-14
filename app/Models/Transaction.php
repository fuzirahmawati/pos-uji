<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'customer_id',
        'subtotal_amount',
        'discount_amount',
        'member_discount_amount',
        'points_earned',
        'points_redeemed',
        'points_reward_amount',
        'promotion_name',
        'total_amount',
        'paid_amount',
        'change_amount',
        'payment_method',
        'order_type',
        'status',
        'void_reason',
        'voided_by',
        'voided_at',
        'service_fee_enabled',
        'service_fee_type',
        'service_fee_value',
        'service_fee_amount',
        'tax_enabled',
        'tax_type',
        'tax_value',
        'tax_amount',
    ];

    protected $casts = [
        'subtotal_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'member_discount_amount' => 'decimal:2',
        'points_earned' => 'integer',
        'points_redeemed' => 'integer',
        'points_reward_amount' => 'decimal:2',
        'voided_at' => 'datetime',
        'service_fee_enabled' => 'boolean',
        'service_fee_value' => 'decimal:2',
        'service_fee_amount' => 'decimal:2',
        'tax_enabled' => 'boolean',
        'tax_value' => 'decimal:2',
        'tax_amount' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function voider()
    {
        return $this->belongsTo(User::class, 'voided_by');
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }
}