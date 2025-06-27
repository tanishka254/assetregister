<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorsTable extends Migration
{
    public function up()
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();

            $table->string('area_office')->nullable();
            $table->string('vendor_firm_name')->nullable();
            $table->string('business_of_vendor')->nullable();
            $table->text('full_address')->nullable();
            $table->string('contact_no_1')->nullable();
            $table->string('contact_no_2')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('pan_no')->nullable();
            $table->string('cst_no')->nullable();
            $table->string('state_st_no')->nullable();
            $table->string('tin_no')->nullable();
            $table->string('service_tax_no')->nullable();
            
            // Image paths - store filenames/paths as strings
            $table->string('firm_reg_image')->nullable();
            $table->string('pan_card_image')->nullable();
            $table->string('cst_cert_image')->nullable();
            $table->string('tin_cert_image')->nullable();
            $table->string('service_tax_cert_image')->nullable();

            $table->date('reg_date')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendors');
    }
}
