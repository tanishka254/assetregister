<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFixedAssetRegistersTable extends Migration
{
    public function up()
    {   if (!Schema::hasTable('fixed_asset_registers'))
        Schema::create('fixed_asset_registers', function (Blueprint $table) {
            $table->id();
            $table->integer('s_no');
            $table->integer('opening_qty');
            $table->decimal('opening_amount', 15, 2);
            
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('asset_codes')->onDelete('cascade');
            
            $table->string('asset_code');
            $table->string('invoice_no');
            $table->string('location');
            
            $table->integer('purchase_qty')->nullable();
            $table->decimal('purchase_amount', 15, 2)->nullable();
            
            $table->integer('sale_qty')->nullable();
            $table->decimal('sale_amount', 15, 2)->nullable();
            
            $table->decimal('depreciation', 15, 2)->nullable();
            
            $table->integer('closing_qty')->nullable();
            $table->decimal('closing_amount', 15, 2)->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('fixed_asset_registers');
    }
}
