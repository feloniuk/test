<?php

namespace Modules\CMS\Database\Seeders\versions\v1_2_0;

use App\Models\File;
use Illuminate\Database\Seeder;
use Modules\CMS\Http\Models\ThemeOption;
use Modules\MediaManager\Http\Models\ObjectFile;

class ThemeOptionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run() {
        $paymentLogoId = File::insertGetId([
            // 'id' => 1151,
            'params' => '{"size":16.1826171875,"type":"png"}',
            'object_type' => 'png',
            'object_id' => NULL,
            'uploaded_by' => 1,
            'file_name' => '20230507/0e705ad6e849d5118b9d7ee06bae8ac9.png',
            'file_size' => 16.18,
            'original_file_name' => 'Frame 94913.png',
        ]);

        $footerLogoId = File::insertGetId([
            // 'id' => 1167,
            'params' => '{"size":3.666015625,"type":"png"}',
            'object_type' => 'png',
            'object_id' => NULL,
            'uploaded_by' => 1,
            'file_name' => '20230508/eee1c999851b738e2646361b44370fec.png',
            'file_size' => 3.67,
            'original_file_name' => '',
        ]);

        $themeId = ThemeOption::insertGetId([
            //'id' => 165,
            'name' => 'fashion_v5_template_footer_logo',
            'value' => '1167',
        ]);

        ObjectFile::insert([
            // 'id' => 260,
            'object_type' => 'theme_options',
            'object_id' => $themeId,
            'file_id' => $footerLogoId,
        ]);

        $themeId = ThemeOption::insertGetId([
            //'id' => 166,
            'name' => 'fashion_v5_template_google_play',
            'value' => '',
        ]);
        ObjectFile::insert([
            //'id' => 261,
            'object_type' => 'theme_options',
            'object_id' => $themeId,
            'file_id' => 577,
        ]);

        $themeId = ThemeOption::insertGetId([
            //'id' => 167,
            'name' => 'fashion_v5_template_app_store',
            'value' => '',
        ]);
        ObjectFile::insert([
            //'id' => 262,
            'object_type' => 'theme_options',
            'object_id' => $themeId,
            'file_id' => 578,
        ]);


        $themeId = ThemeOption::insertGetId([
            //'id' => 168,
            'name' => 'fashion_v5_template_payment_methods',
            'value' => '',
        ]);
        ObjectFile::insert([
            // 'id' => 263,
            'object_type' => 'theme_options',
            'object_id' => $themeId,
            'file_id' => $paymentLogoId,
        ]);

        $themeId = ThemeOption::insertGetId([
            //'id' => 169,
            'name' => 'fashion_v5_template_phone_no',
            'value' => '0',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 170,
            'name' => 'fashion_v5_template_email',
            'value' => '0',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 171,
            'name' => 'fashion_v5_template_currency',
            'value' => '0',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 172,
            'name' => 'fashion_v5_template_footer',
            'value' => '{"main":{"text_color":"#2c2c2c","bg_color":"#f2f3f5","direction":"center","about_us":{"sort":"1","status":"1","title":"About Us","data":{"short_details":"The ultimate all-in-one solution for your ecommerce business worldwide.","download_app":"Download Our App","google_play_link":"https:\\/\\/play.google.com\\/store\\/games","app_store_link":"https:\\/\\/www.apple.com\\/app-store\\/"}},"useful_links":{"sort":"2","status":"0","title":"Useful Links","data":{"1":{"label":"About Us","link":"' . url('/') . '/page\\/about-us"},"2":{"label":"Contact Us","link":"' . url('/') . '/page\\/contact-us"},"3":{"label":"Privacy Policy","link":"' . url('/') . '/page\\/privacy-policy"},"4":{"label":"Refund Policy","link":"' . url('/') . '/page\\/refund-policy"},"5":{"label":"Digital Payment","link":"' . url('/') . '/page\\/digital-payments"},"6":{"label":"Track Order","link":"' . url('/') . '/track-order"},"7":{"label":"All Products","link":"' . url('/') . '/search-products"},"8":{"label":"Be A Seller","link":"' . url('/') . '/seller\\/sign-up"}}},"pages":{"sort":"3","status":"1","title":"Home Pages","data":{"1":{"label":"Homepage - Mixed","link":"' . url('/') . '/page\\/home-1"},"2":{"label":"Homepage - Furniture","link":"' . url('/') . '/page\\/home-3"},"3":{"label":"Homepage - Digital Product","link":"' . url('/') . '/page\\/home-6"},"4":{"label":"Homepage - Groceries","link":"' . url('/') . '/page\\/home-7"},"5":{"label":"Homepage - Fashion - I","link":"' . url('/') . '/page\\/home-8"},"6":{"label":"Homepage - Fashion - II","link":"' . url('/') . '/page\\/home-5"},"7":{"label":"Homepage - Fashion - III","link":"' . url('/') . '/page\\/home-2"},"8":{"label":"Homepage - Fashion - IV","link":"' . url('/') . '/page\\/home-4"}}},"categories":{"sort":"4","status":"0","title":"Categories","data":{"1":{"label":"Electronics Devices","link":"' . url('/') . '/search-products?categories=Electronic%20Devices"},"2":{"label":"Electronics Accessories","link":"' . url('/') . '/search-products?categories=Electronic%20Accessories"},"3":{"label":"Health and Beauty","link":"' . url('/') . '/search-products?categories=Health%20%26%20Beauty"},"4":{"label":"Babies and Toys","link":"' . url('/') . '/search-products?categories=Babies%20%26%20Toys"},"5":{"label":"Fashion for All","link":"' . url('/') . '/search-products?categories=Fashion"},"6":{"label":"Watches & Accessories","link":"' . url('/') . '/search-products?categories=Watches%20%26%20Accessories"},"7":{"label":"Sports and Outdoor","link":"' . url('/') . '/search-products?categories=Sports%20%26%20Outdoor"},"8":{"label":"Automobile & Bicycles","link":"' . url('/') . '/search-products?categories=Automotive%20%26%20Motorbike"}}},"contact_us":{"sort":"5","status":"1","title":"Contact Us","data":{"address":"Address: 184 Main Rd E, St Albans, Australia","email":"admin@coolorca.net","phone":"+12013828901","social_title":"Stay Connected","social_data":{"1":{"label":"facebook","link":"https:\\/\\/www.facebook.com"},"2":{"label":"youtube","link":"https:\\/\\/www.youtube.com"},"3":{"label":"whatsapp","link":""},"4":{"label":"instagram","link":"https:\\/\\/www.instagram.com"},"5":{"label":"wechat","link":""},"6":{"label":"tiktok","link":""},"7":{"label":"telegram","link":""},"8":{"label":"snapchat","link":""},"9":{"label":"twitter","link":"https:\\/\\/www.twitter.com"},"10":{"label":"reddit","link":""},"11":{"label":"quora","link":""},"12":{"label":"skype","link":""},"13":{"label":"microsoft_teams","link":""},"14":{"label":"linkedin","link":"https:\\/\\/www.linkedin.com"}}}}},"bottom":{"status":"1","text_color":"#ffffff","bg_color":"#2c2c2c","border_top":"#050505","title":"\\u00a92023 CoolOrca.com, Inc. | All Rights Reserved","position":"center"}}',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 173,
            'name' => 'fashion_v5_template_header',
            'value' => '{"top":{"show_header":"0","text_color":"#2c2c2c","bg_color":"#F37012","show_phone":"1","phone":"+12013828902","show_email":"1","email":"admin@coolorca.net","show_seller":"1","show_compare":"1","show_currency":"1","show_language":"1"},"main":{"text_color":"#2c2c2c","bg_color":"#ffffff","show_logo":"1","show_searchbar":"1","show_account":"1","show_wishlist":"1","show_cart":"1","show_track":"0"},"bottom":{"text_color":"#2c2c2c","bg_color":"#ffffff","show_category":"0","category_expand":"1","border_top":"#dfdfdf","border_bottom":"#dfdfdf","show_page_menu":"0","show_download_app":"0","show_google_play":"1","google_play_link":"https:\\/\\/play.google.com\\/store\\/games","show_app_store":"1","app_store_link":"https:\\/\\/www.apple.com\\/app-store\\/"},"bottom_category":{"text_color":"#2c2c2c","bg_color":"#f3f3f3"}}',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 174,
            'name' => 'fashion_v5_template_header_logo',
            'value' => '1167',
        ]);
        ObjectFile::insert([
            // 'id' => 264,
            'object_type' => 'theme_options',
            'object_id' => $themeId,
            'file_id' => $footerLogoId,
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 175,
            'name' => 'fashion_v5_template_is_color_picker_active',
            'value' => '0',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 176,
            'name' => 'fashion_v5_template_social',
            'value' => '{"facebook":"1","whatsapp":"1","instagram":"1","pinterest":"1","linkedin":"1"}',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 177,
            'name' => 'fashion_v5_template_page',
            'value' => '{"term_condition":"privacy-policy","slider":"home-page"}',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 178,
            'name' => 'fashion_v5_template_header_mobile_logo',
            'value' => '1167',
        ]);
        ObjectFile::insert([
            // 'id' => 265,
            'object_type' => 'theme_options',
            'object_id' => $themeId,
            'file_id' => $footerLogoId,
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 179,
            'name' => 'fashion_v5_template_download_google_play_logo',
            'value' => '',
        ]);
        ObjectFile::insert([
            // 'id' => 266,
            'object_type' => 'theme_options',
            'object_id' => $themeId,
            'file_id' => 653,
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 180,
            'name' => 'fashion_v5_template_download_app_store_logo',
            'value' => '',
        ]);
        ObjectFile::insert([
            // 'id' => 267,
            'object_type' => 'theme_options',
            'object_id' => $themeId,
            'file_id' => 652,
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 181,
            'name' => 'fashion_v5_template_primary_color',
            'value' => '#19c880',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 182,
            'name' => 'fashion_v5_template_product',
            'value' => '{"add_to_cart":"1","wishlist":"1","compare":"1","quick_view":"1","review":"1","price":"1","badge":"1","height":"192"}',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 183,
            'name' => 'default_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 184,
            'name' => 'fashion_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 185,
            'name' => 'groceries_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 186,
            'name' => 'mixed_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 187,
            'name' => 'fashion_v2_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 188,
            'name' => 'fashion_v3_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 189,
            'name' => 'furniture_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 190,
            'name' => 'fashion_v4_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 191,
            'name' => 'digital_template_font_family',
            'value' => 'DM Sans, sans-serif',
        ]);
        $themeId = ThemeOption::insertGetId([
            //'id' => 192,
            'name' => 'fashion_v5_template_font_family',
            'value' => 'Poppins, sans-serif',
        ]);
    }
}
