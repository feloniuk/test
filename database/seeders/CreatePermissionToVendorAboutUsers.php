<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class CreatePermissionToVendorAboutUsers extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Permission::where('name', 'App\Http\Controllers\Vendor\VendorPersonnelController@index')->delete();
        Permission::where('name', 'App\Http\Controllers\Vendor\VendorPersonnelController@create')->delete();
        Permission::where('name', 'App\Http\Controllers\Vendor\VendorPersonnelController@store')->delete();
        Permission::where('name', 'App\Http\Controllers\Vendor\VendorPersonnelController@edit')->delete();
        Permission::where('name', 'App\Http\Controllers\Vendor\VendorPersonnelController@update')->delete();
        Permission::where('name', 'App\Http\Controllers\Vendor\VendorPersonnelController@delete')->delete();
        
        if (\DB::table('permissions')->where('controller_path', 'App\Http\Controllers\Vendor\VendorPersonnelController')->doesntExist()) {

            $id_permission_index = \DB::table('permissions')->insertGetId([
                    'name' => 'App\Http\Controllers\Vendor\VendorPersonnelController@index',
                    'controller_path' => 'App\Http\Controllers\Vendor\VendorPersonnelController',
                    'controller_name' => 'VendorPersonnelController',
                    'method_name' => 'index',
            ]);

            $id_permission_create_user = \DB::table('permissions')->insertGetId([
                'name' => 'App\Http\Controllers\Vendor\VendorPersonnelController@create',
                'controller_path' => 'App\Http\Controllers\Vendor\VendorPersonnelController',
                'controller_name' => 'VendorPersonnelController',
                'method_name' => 'create',
            ]);

            $id_permission_edit_user = \DB::table('permissions')->insertGetId([
                'name' => 'App\Http\Controllers\Vendor\VendorPersonnelController@edit',
                'controller_path' => 'App\Http\Controllers\Vendor\VendorPersonnelController',
                'controller_name' => 'VendorPersonnelController',
                'method_name' => 'edit',
            ]);

            $id_permission_update_user = \DB::table('permissions')->insertGetId([
                'name' => 'App\Http\Controllers\Vendor\VendorPersonnelController@update',
                'controller_path' => 'App\Http\Controllers\Vendor\VendorPersonnelController',
                'controller_name' => 'VendorPersonnelController',
                'method_name' => 'update',
            ]);

            $id_permission_delete_user = \DB::table('permissions')->insertGetId([
                'name' => 'App\Http\Controllers\Vendor\VendorPersonnelController@delete',
                'controller_path' => 'App\Http\Controllers\Vendor\VendorPersonnelController',
                'controller_name' => 'VendorPersonnelController',
                'method_name' => 'delete',
            ]);

            \DB::table('permission_roles')->insert([
                [
                    'permission_id' => $id_permission_index,
                    'role_id' => '2',
                ],
                [
                    'permission_id' => $id_permission_edit_user,
                    'role_id' => '2',                    
                ],
                [
                    'permission_id' => $id_permission_delete_user,
                    'role_id' => '2',                    
                ],
                [
                    'permission_id' => $id_permission_update_user,
                    'role_id' => '2',                    
                ],
                [
                    'permission_id' => $id_permission_create_user,
                    'role_id' => '2',                    
                ],


            ]);

        }
    }
}
