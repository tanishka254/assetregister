<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('asset_codes', function (Blueprint $table) {
            // Drop old column if it exists
            if (Schema::hasColumn('asset_codes', 'team_office')) {
                $table->dropColumn('team_office');
            }

            // Add new columns
            $table->string('office_type')->nullable();
            $table->string('office_name')->nullable();
        });
    }

    public function down()
    {
        Schema::table('asset_codes', function (Blueprint $table) {
            // Rollback logic
            $table->dropColumn(['office_type', 'office_name']);
            $table->string('team_office')->nullable();
        });
    }
};
