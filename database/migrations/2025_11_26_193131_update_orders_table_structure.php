<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Obriši stare kolone
            $table->dropColumn(['order_number', 'customer_name', 'customer_email', 'amount', 'status']);

            // Dodaj nove kolone
            $table->string('channel')->after('order_date');
            $table->string('sku')->after('channel');
            $table->text('item_description')->after('sku');
            $table->string('origin')->after('item_description');
            $table->string('so_number')->unique()->after('origin');
            $table->decimal('cost', 10, 2)->after('so_number');
            $table->decimal('shipping_cost', 10, 2)->after('cost');
            $table->decimal('total_price', 10, 2)->after('shipping_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Vrati stare kolone
            $table->dropColumn(['channel', 'sku', 'item_description', 'origin', 'so_number', 'cost', 'shipping_cost', 'total_price']);

            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
        });
    }
};
