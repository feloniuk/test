<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorVerifiedTable extends Migration
{
    public function up()
    {
        Schema::create('vendor_verifieds', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->BigInteger('vendor_id');
            $table->boolean('verified')->default(false);
            $table->boolean('phone')->default(false);
            $table->boolean('address')->default(false);
            $table->string('image')->nullable();
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendor_verifieds');
    }
}
