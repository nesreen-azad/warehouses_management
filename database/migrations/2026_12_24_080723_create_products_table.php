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
        Schema::create('products', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('name', 100);
            $table->string('sku', 9)->unique();
            $table->text('description')->nullable();
            $table->foreignUlid('category_id')->references('id')->on('categories')->restrictOnDelete();
            $table->unsignedMediumInteger('minimum_stock');
            $table->boolean('is_active')->default(false);
            $table->foreignUlid('unit_id')->references('id')->on('measurement_units')->restrictOnDelete();
            $table->decimal('sale_price', 13, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
