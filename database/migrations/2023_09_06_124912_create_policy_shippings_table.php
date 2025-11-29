<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePolicyShippingsTable extends Migration
{
    public function up()
    {
        Schema::create('policy_shippings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('vendor_id');
            $table->string('slug')->default('Null');
            $table->string('title')->default('Null');
            $table->longText('description');
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('policy_shippings');
    }
}

