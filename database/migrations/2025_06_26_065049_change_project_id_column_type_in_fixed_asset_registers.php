<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeProjectIdColumnTypeInFixedAssetRegisters extends Migration
{
    public function up()
    {
        Schema::table('fixed_asset_registers', function (Blueprint $table) {
            // Drop the foreign key first (if it exists)
            $table->dropForeign(['project_id']);
            
            // Change the column type to string
            $table->string('project_id')->change();
        });
    }

    public function down()
    {
        Schema::table('fixed_asset_registers', function (Blueprint $table) {
            $table->integer('project_id')->change();
            $table->foreign('project_id')->references('id')->on('asset_codes')->onDelete('cascade');
        });
    }
}
