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
            $table->index('order_code');
            $table->index('user_id');
            $table->index('product_id');
            $table->index('status');
        });

        Schema::table('payment_histories', function (Blueprint $table) {
            $table->index('order_code');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index('category_id');
            $table->index('stock');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('product_id');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->index('product_id');
            $table->index('user_id');
        });

        Schema::table('ratings', function (Blueprint $table) {
            $table->index('product_id');
            $table->index('user_id');
        });

        Schema::table('action_logs', function (Blueprint $table) {
            $table->index('product_id');
            $table->index('action');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['order_code']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['product_id']);
            $table->dropIndex(['status']);
        });

        Schema::table('payment_histories', function (Blueprint $table) {
            $table->dropIndex(['order_code']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
            $table->dropIndex(['stock']);
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['product_id']);
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
            $table->dropIndex(['user_id']);
        });

        Schema::table('ratings', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
            $table->dropIndex(['user_id']);
        });

        Schema::table('action_logs', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
            $table->dropIndex(['action']);
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });
    }
};
