<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateListingQuantitysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('listing_quantitys', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('vendor_id');
            $table->bigInteger('premium_tool_id');
            $table->bigInteger('premium_tool_transaction_id')->unsigned();
            $table->integer('stock_limit')->nullable();
            $table->integer('sold_limit')->nullable();
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            $table->foreign('premium_tool_id')->references('id')->on('premium_tools')->onDelete('cascade');
            $table->foreign('premium_tool_transaction_id')->references('id')->on('premium_tool_transactions')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('listing_quantitys');
    }
}
