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
        Schema::table('coupons', function (Blueprint $table) {
            $table->decimal('min_purchase', 10, 2)->nullable()->after('is_percentage');
            $table->integer('max_uses')->nullable()->after('min_purchase');
            $table->integer('current_uses')->default(0)->after('max_uses');
            $table->integer('user_limit')->nullable()->after('current_uses');
            $table->boolean('is_active')->default(true)->after('user_limit');
            $table->enum('applicable_to', ['all', 'categories', 'products'])->default('all')->after('is_active');
            $table->text('description')->nullable()->after('applicable_to');
            $table->string('type')->default('general')->after('description');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['min_purchase', 'max_uses', 'current_uses','user_limit','is_active','applicable_to','description','type']);
        });
    }
};
