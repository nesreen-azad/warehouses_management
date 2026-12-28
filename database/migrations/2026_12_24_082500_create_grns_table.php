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
        Schema::create('grns', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('reference_number', 20)->unique();
            $table->foreignUlid('warehouse_id')->references('id')->on('warehouses')->restrictOnDelete();
            $table->enum('status', ['accepted', 'pending', 'rejected'])->default('pending');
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
        Schema::dropIfExists('grns');
    }
};
