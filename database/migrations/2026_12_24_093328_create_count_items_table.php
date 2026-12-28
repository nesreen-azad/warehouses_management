<?php

declare(strict_types=1);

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
        Schema::create('count_items', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('product_id')->references('id')->on('products')->restrictOnDelete();
            $table->foreignUlid('unit_id')->references('id')->on('measurement_units')->restrictOnDelete();
            $table->float('qty');
            $table->foreignUlid('count_id')->references('id')->on('stock_counts')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('count_items');
    }
};
