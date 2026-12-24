<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_cost_to_order_details_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->decimal('cost_unit', 12, 4)->nullable()->after('unit_price');
            $table->decimal('cost_total', 12, 2)->nullable()->after('cost_unit');
        });
    }

    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn(['cost_unit', 'cost_total']);
        });
    }
};
