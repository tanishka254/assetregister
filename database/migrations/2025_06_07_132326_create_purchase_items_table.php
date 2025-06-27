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
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_processing_document_id')->constrained()->onDelete('cascade');
            $table->string('item');
            $table->text('specification');
            $table->integer('quantity');
            $table->string('unit');
           
            $table->text('vendor_data')->nullable(); // Example: { "vendor_id": { "unit_rate": 100, "value": 200 }, ... }
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
