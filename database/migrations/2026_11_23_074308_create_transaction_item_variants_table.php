<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_item_variants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaction_item_id')
                ->constrained('transaction_items')
                ->cascadeOnDelete();

            $table->string('variant_name');
            $table->string('option_name');
            $table->decimal('additional_price', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_item_variants');
    }
};