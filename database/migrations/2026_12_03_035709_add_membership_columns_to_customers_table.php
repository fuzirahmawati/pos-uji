<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('member_number', 20)->nullable()->unique();
            $table->boolean('is_member')->default(false);
            $table->unsignedInteger('points_balance')->default(0);
            $table->timestamp('joined_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['member_number']);
            $table->dropColumn([
                'member_number',
                'is_member',
                'points_balance',
                'joined_at',
            ]);
        });
    }
};