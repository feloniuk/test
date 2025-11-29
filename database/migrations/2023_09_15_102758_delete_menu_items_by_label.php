<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeleteMenuItemsByLabel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            DB::table('menu_items')->where('label', 'Plans')->delete();
            DB::table('menu_items')->where('label', 'FAQ')->delete();
            DB::table('menu_items')->where('label', 'Topics')->delete();

            DB::table('menu_items')->insert([
                [
                    'label' => 'Plans',
                    'link' => 'plan/all',
                    'params' => '{"permission":"App\\Http\\Controllers\\PlanController@index","route_name":["plan-all"]}',
                    'is_default' => 1,
                    'menu' => 1,
                    'depth' => 1,
                    'parent' => 57,
                    'sort' => 44,
                    'is_custom_menu' => 1,
                    'created_at' => \Carbon\Carbon::now(),
                ],
                [
                    'label' => 'FAQ',
                    'link' => 'faq/all',
                    'params' => '{"permission":"App\\Http\\Controllers\\FaqController@index","route_name":["faq-list"]}',
                    'is_default' => 1,
                    'menu' => 1,
                    'depth' => 1,
                    'parent' => 57,
                    'sort' => 45,
                    'is_custom_menu' => 1,
                    'created_at' => \Carbon\Carbon::now(),
                ],
                [
                    'label' => 'Topics',
                    'link' =>'topics/all',
                    'params' => '{"permission":"App\\Http\\Controllers\\FaqController@index","route_name":["topics_list"]}',
                    'is_default' => 1,
                    'menu' => 1,
                    'depth' => 1,
                    'parent' => 57,
                    'sort' => 46,
                    'is_custom_menu' => 1,
                    'created_at' => \Carbon\Carbon::now(),
                ],

                [
                'label' => 'Vendors Staff',
                'link' =>'vendors/staff',
                'params' => '{"permission":"App\\Http\\Controllers\\VendorController@vendorStaff","route_name":["vendors.index.staff"]}',
                'is_default' => 1,
                'menu' => 1,
                'depth' => 1,
                'parent' => 30,
                'sort' => 23,
                'is_custom_menu' => 0,
                'created_at' => \Carbon\Carbon::now(),
            ]
            ]);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
