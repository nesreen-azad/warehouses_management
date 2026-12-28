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
        Schema::create('stock_transfers', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('reference_number', 20)->unique();
            $table->foreignUlid('from_warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
            $table->foreignUlid('to_warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
            $table->text('note')->nullable();
            $table->foreignUlid('created_by')->references('id')->on('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};
