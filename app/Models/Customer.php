<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'member_number',
        'is_member',
        'points_balance',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'is_member' => 'boolean',
            'points_balance' => 'integer',
            'joined_at' => 'datetime',
        ];
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function pointHistories()
    {
        return $this->hasMany(CustomerPointHistory::class);
    }
}