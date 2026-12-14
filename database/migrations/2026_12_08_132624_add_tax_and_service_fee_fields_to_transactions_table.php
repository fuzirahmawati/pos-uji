<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->boolean('service_fee_enabled')->default(false);
            $table->string('service_fee_type')->default('percentage');
            $table->decimal('service_fee_value', 15, 2)->default(0);
            $table->decimal('service_fee_amount', 15, 2)->default(0);

            $table->boolean('tax_enabled')->default(false);
            $table->string('tax_type')->default('percentage');
            $table->decimal('tax_value', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'service_fee_enabled',
                'service_fee_type',
                'service_fee_value',
                'service_fee_amount',
                'tax_enabled',
                'tax_type',
                'tax_value',
                'tax_amount',
            ]);
        });
    }
};