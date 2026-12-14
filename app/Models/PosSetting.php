<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosSetting extends Model
{
    protected $fillable = [
        'tax_enabled',
        'tax_type',
        'tax_value',
        'service_fee_enabled',
        'service_fee_type',
        'service_fee_value',
        'store_name',
        'store_logo',
        'store_address',
        'store_phone',
        'store_email',
        'store_description',
    ];

    protected $casts = [
        'tax_enabled' => 'boolean',
        'tax_value' => 'decimal:2',
        'service_fee_enabled' => 'boolean',
        'service_fee_value' => 'decimal:2',
    ];
}