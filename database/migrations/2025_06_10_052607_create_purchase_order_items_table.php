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
        Schema::create('purchase_order_items', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('purchase_order_id');
        $table->integer('qty')->nullable();
        $table->string('item')->nullable();
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2)->nullable();
        $table->decimal('gst', 10, 2)->nullable();
        $table->decimal('line_total', 10, 2)->nullable();
        $table->timestamps();

        $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
    }
};
