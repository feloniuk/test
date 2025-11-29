<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddTopicsToFaq extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (\DB::table('menu_items')->where('label', 'Topics')->doesntExist()) {

            $id_menu = \DB::table('menu_items')->where('label', 'FAQ')->value('id');

            \DB::table('menu_items')->insert([
                [
                    'label' => 'All Topics',
                    'link' => 'Topics/All',
                    'is_default' => 1,
                    'parent' => $id_menu,
                    'menu' => 1,
                    'depth' => 1,
                    'is_custom_menu' => 1,
                ],
                [
                    'label' => 'Add Topics', 
                    'link' => 'Topics/Add',
                    'is_default' => 1,
                    'parent' => $id_menu,
                    'menu' => 1, 
                    'depth' => 1,
                    'is_custom_menu' => 1,
                ],
            ]);

        }
    }
}
