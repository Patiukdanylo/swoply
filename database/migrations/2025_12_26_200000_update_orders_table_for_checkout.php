<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop old columns if they exist
            if (Schema::hasColumn('orders', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            // Add new columns
            if (!Schema::hasColumn('orders', 'buyer_id')) {
                $table->foreignId('buyer_id')->after('id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('orders', 'seller_id')) {
                $table->foreignId('seller_id')->after('buyer_id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('orders', 'product_id')) {
                $table->foreignId('product_id')->after('seller_id')->constrained('products')->onDelete('cascade');
            }
            if (!Schema::hasColumn('orders', 'shipping_name')) {
                $table->string('shipping_name')->after('status');
            }
            if (!Schema::hasColumn('orders', 'shipping_email')) {
                $table->string('shipping_email')->after('shipping_name');
            }
            if (!Schema::hasColumn('orders', 'shipping_phone')) {
                $table->string('shipping_phone')->after('shipping_email');
            }
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->string('shipping_address')->after('shipping_phone');
            }
            if (!Schema::hasColumn('orders', 'shipping_city')) {
                $table->string('shipping_city')->after('shipping_address');
            }
            if (!Schema::hasColumn('orders', 'shipping_postal_code')) {
                $table->string('shipping_postal_code')->after('shipping_city');
            }
            if (!Schema::hasColumn('orders', 'shipping_country')) {
                $table->string('shipping_country')->default('Belgium')->after('shipping_postal_code');
            }
            if (!Schema::hasColumn('orders', 'buyer_notes')) {
                $table->text('buyer_notes')->nullable()->after('shipping_country');
            }
            if (!Schema::hasColumn('orders', 'seller_notes')) {
                $table->text('seller_notes')->nullable()->after('buyer_notes');
            }
            if (!Schema::hasColumn('orders', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'shipped_at')) {
                $table->timestamp('shipped_at')->nullable()->after('approved_at');
            }
            if (!Schema::hasColumn('orders', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('shipped_at');
            }
        });

        // Update status enum - need to recreate the column
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status_new')->default('pending')->after('total_amount');
        });
        
        \DB::statement("UPDATE orders SET status_new = status");
        
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        
        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('status_new', 'status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['buyer_id']);
            $table->dropForeign(['seller_id']);
            $table->dropForeign(['product_id']);
            $table->dropColumn([
                'buyer_id', 'seller_id', 'product_id',
                'shipping_name', 'shipping_email', 'shipping_phone',
                'shipping_address', 'shipping_city', 'shipping_postal_code',
                'shipping_country', 'buyer_notes', 'seller_notes',
                'approved_at', 'shipped_at', 'completed_at'
            ]);
            $table->foreignId('user_id')->constrained('users');
        });
    }
};
