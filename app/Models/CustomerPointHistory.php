<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPointHistory extends Model
{
    protected $fillable = [
        'customer_id',
        'transaction_id',
        'reference_key',
        'type',
        'points',
        'description',
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}