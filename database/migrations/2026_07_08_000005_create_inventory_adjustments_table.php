<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_adjustments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('batch_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('adjustment_reason_id')->constrained('adjustment_reasons')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('old_quantity');
            $table->unsignedInteger('new_quantity');
            $table->integer('quantity_difference');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_adjustments');
    }
};
