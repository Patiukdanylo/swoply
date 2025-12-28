<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // For SQLite, we need to recreate the column
        // First, add a temporary column
        Schema::table('products', function (Blueprint $table) {
            $table->string('status_temp')->default('active')->after('stock');
        });

        // Copy data
        DB::statement("UPDATE products SET status_temp = status");

        // Drop old column
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        // Rename temp to status
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('status_temp', 'status');
        });
    }

    public function down(): void
    {
        // Revert to enum (though this won't restore the CHECK constraint in SQLite)
        Schema::table('products', function (Blueprint $table) {
            $table->string('status_temp')->default('active')->after('stock');
        });

        DB::statement("UPDATE products SET status_temp = CASE WHEN status IN ('active', 'inactive') THEN status ELSE 'inactive' END");

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('status_temp', 'status');
        });
    }
};
