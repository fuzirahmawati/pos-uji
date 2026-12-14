<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Tunai',
                'code' => 'cash',
            ],
            [
                'name' => 'Transfer Bank',
                'code' => 'bank_transfer',
            ],
            [
                'name' => 'QRIS',
                'code' => 'qris',
            ],
            [
                'name' => 'E-Wallet',
                'code' => 'e_wallet',
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['code' => $method['code']],
                [
                    'name' => $method['name'],
                    'is_active' => true,
                ]
            );
        }
    }
}