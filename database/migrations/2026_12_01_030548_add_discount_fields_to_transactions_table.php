<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('subtotal_amount', 15, 2)->nullable()->after('total_amount');
            $table->decimal('discount_amount', 15, 2)->default(0)->after('subtotal_amount');
            $table->string('promotion_name')->nullable()->after('discount_amount');
        });

        DB::table('transactions')->update([
            'subtotal_amount' => DB::raw('total_amount'),
        ]);
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal_amount',
                'discount_amount',
                'promotion_name',
            ]);
        });
    }
};