<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateUsersIVendorMenu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (\DB::table('menu_items')->where('label', 'VendorPersonnel')->where('menu', 3)->doesntExist()) {

            $id_menu = \DB::table('menu_items')->insertGetId([
                'label' => 'VendorPersonnel',
                'link' => 'VendorPersonnel',
                'is_default' => 1,
                'parent' => 0,
                'menu' => 3,
                'depth' => 0,
                'is_custom_menu' => 1,
                'icon' => 'fas fa-users',
            ]);

            \DB::table('menu_items')->insert([
                [
                    'label' => 'All users',
                    'link' => 'users/all',
                    'is_default' => 1,
                    'parent' => $id_menu,
                    'menu' => 3,
                    'depth' => 1,
                    'is_custom_menu' => 1,
                ],
                [
                    'label' => 'Create',
                    'link' => 'users/create',
                    'is_default' => 1,
                    'parent' => $id_menu,
                    'menu' => 3,
                    'depth' => 1,
                    'is_custom_menu' => 1,
                ],
            ]);

        }
    }
}
