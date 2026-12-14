<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Snapshot identitas pengguna saat aktivitas dilakukan
            $table->string('user_name');
            $table->string('user_role')->nullable();

            // Jenis aktivitas dan modul yang terpengaruh
            $table->string('action');
            $table->string('module');
            $table->text('description');

            // Referensi data yang mengalami perubahan
            $table->nullableMorphs('subject');

            // Informasi tambahan sebelum/sesudah perubahan
            $table->json('properties')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('module');
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};