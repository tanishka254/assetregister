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
        Schema::table('purchase_processing_documents', function (Blueprint $table) {
            $table->enum('pd_hr_status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->enum('manager_finance_status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->enum('coo_status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_processing_documents', function (Blueprint $table) {
            //
        });
    }
};
