<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pos_settings', function (Blueprint $table) {
            $table->string('store_name')->default('RUANG SEDUH');
            $table->string('store_logo')->nullable();
            $table->text('store_address')->nullable();
            $table->string('store_phone', 30)->nullable();
            $table->string('store_email')->nullable();
            $table->text('store_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pos_settings', function (Blueprint $table) {
            $table->dropColumn([
                'store_name',
                'store_logo',
                'store_address',
                'store_phone',
                'store_email',
                'store_description',
            ]);
        });
    }
};