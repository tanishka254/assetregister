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
        Schema::create('asset_codes', function (Blueprint $table) {
            $table->id();
            $table->string('team_office');
            $table->string('item_type');
            $table->string('item_name');
            $table->string('item_code');
            $table->string('project_id');
            $table->integer('qty');
            $table->decimal('g_total', 10, 2);
            $table->unsignedBigInteger('vendor_id'); // foreign key to vendors table
            $table->string('bill_no');
            $table->date('date');
            $table->text('remark')->nullable();
            $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_codes');
    }
};
