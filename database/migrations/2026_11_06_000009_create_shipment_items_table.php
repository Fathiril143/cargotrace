<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->cascadeOnDelete();
            $table->string('sku', 80)->nullable();
            $table->string('description');
            $table->unsignedInteger('quantity')->default(1);
            $table->string('unit', 24)->default('piece');
            $table->decimal('unit_weight_kg', 10, 3)->nullable();
            $table->decimal('volume_m3', 10, 3)->nullable();
            $table->timestamps();
            $table->index(['shipment_id', 'sku']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
    }
};
