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
        Schema::table('users', function (Blueprint $table) {
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            $table->enum('business_type', ['Sole', 'Owner', 'Partnership', 'Corporation'])->nullable();
            $table->string('tax_id_no')->nullable();
            $table->timestamp('receiving_hours')->nullable();
            $table->enum('chain_stores', ['Yes', 'No'])->nullable();
            $table->string('zone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'city',
                'state',
                'zip_code',
                'business_type',
                'tax_id_no',
                'receiving_hours',
                'chain_stores',
                'zone',
            ]);
        });
    }
};
