<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMenuItemToMenuItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    { DB::table('menu_items')->insert([
        [
            'label' => 'Brands',
            'link' => 'brands',
            'params' => '{"permission":"App\\Http\\Controllers\\Vendor\\BrandController@index", "route_name":["vendor.brands.index"]}',
            'is_default' => 1,
            'menu' => 3,
            'icon' => '',
            'depth' => 1,
            'parent' => 154,
            'sort' => 12,
            'is_custom_menu' => 1,
            'created_at' => \Carbon\Carbon::now(),
        ]
    ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
