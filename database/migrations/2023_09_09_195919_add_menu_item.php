<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMenuItem extends Migration
{
    public function up()
    {
        DB::table('menu_items')->insert([
            [
                'label' => 'Gift Wrapping',
                'link' => 'packaging',
                'params' => '{"permission":"App\\Http\\Controllers\\Vendor\\PackagingController@index", "route_name":["vendor.packaging.index"]}',
                'is_default' => 1,
                'menu' => 3,
                'icon' => 'fas fa-gift',
                'depth' => 1,
                'parent' => 154,
                'sort' => 13,
                'is_custom_menu' => 1,
                'created_at' => \Carbon\Carbon::now(),
            ],
            [
                'label' => 'Trash Vendors',
                'link' => 'vendors/trash',
                'params' => '{"permission":"App\\Http\\Controllers\\VendorController@index","route_name":["vendors.index.trash""]}',
                'is_default' => 1,
                'menu' => 1,
                'icon' => '',
                'depth' => 1,
                'parent' => 30,
                'sort' => 22,
                'is_custom_menu' => 0,
                'created_at' => \Carbon\Carbon::now(),
            ]
        ]);
    }

    public function down()
    {
        DB::table('menu_items')->truncate();
    }
}
