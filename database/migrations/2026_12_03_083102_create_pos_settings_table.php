<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_settings', function (Blueprint $table) {
            $table->id();

            // Pengaturan Pajak
            $table->boolean('tax_enabled')->default(false);
            $table->string('tax_type')->default('percentage');
            $table->decimal('tax_value', 15, 2)->default(0);

            // Pengaturan Biaya Layanan
            $table->boolean('service_fee_enabled')->default(false);
            $table->string('service_fee_type')->default('percentage');
            $table->decimal('service_fee_value', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_settings');
    }
};