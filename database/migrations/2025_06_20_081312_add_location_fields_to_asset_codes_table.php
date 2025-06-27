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
        Schema::table('asset_codes', function (Blueprint $table) {
            
            if (!Schema::hasColumn('asset_codes', 'office_type')) {
                $table->string('office_type')->nullable();
            }
            if (!Schema::hasColumn('asset_codes', 'office_name')) {
                $table->string('office_name')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_codes', function (Blueprint $table) {
             $table->dropColumn([ 'office_type', 'office_name']);
            //
        });
    }
};
