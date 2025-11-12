<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tenant_settings');
    }

    public function down(): void
    {
        // You can recreate the table here if needed for rollback
        Schema::create('tenant_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('allow_notifications')->default(true);
            $table->string('theme_preference')->default('light');
            $table->timestamps();
        });
    }
};