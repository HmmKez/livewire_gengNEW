<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_transactions', function (Blueprint $table) {
            $table->decimal('total_amount', 15, 2)->change();
        });
        
        Schema::table('addons', function (Blueprint $table) {
            $table->decimal('price', 15, 2)->change();
        });
        
        Schema::table('rental_addons', function (Blueprint $table) {
            $table->decimal('subtotal', 15, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('rental_transactions', function (Blueprint $table) {
            $table->decimal('total_amount', 10, 2)->change();
        });
        
        Schema::table('addons', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->change();
        });
        
        Schema::table('rental_addons', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->change();
        });
    }
};