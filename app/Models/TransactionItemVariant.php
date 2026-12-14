<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItemVariant extends Model
{
    protected $fillable = [
        'transaction_item_id',
        'variant_name',
        'option_name',
        'additional_price',
    ];

    public function transactionItem(): BelongsTo
    {
        return $this->belongsTo(TransactionItem::class);
    }
}