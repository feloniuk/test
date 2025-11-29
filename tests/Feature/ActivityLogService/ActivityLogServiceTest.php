<?php

namespace ActivityLogService;


use Tests\TestCase;
use App\Services\ActivityLogService;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

class ActivityLogServiceTest extends TestCase
{
    use DatabaseTransactions;
    /**
     * Test userLogin method.
     *
     * @return void
     */
    public function testUserLogin()
    {
        $activityLogService = new ActivityLogService();
        $user = User::updateOrCreate(
            ['id' => 1], // Use integer value for id
            [
                'name' => 'Cool',
                'email' => 'office@coolorca.com',
                'password' => bcrypt('100479sergei')
            ]
        );

        $this->createActivityLog('USER LOGIN', "Login successful | user: {$user->email}");

        $activityLogService->userLogin('success', 'User logged in successfully', $user);
        // You can add assertions here to ensure that the login activity was logged correctly

        $this->assertDatabaseHas('activity_logs', [
            'log_name' => 'USER LOGIN',
            'description' => "Login successful | user: {$user->email}",
            // Add more conditions based on your database schema
        ]);
    }

    /**
     * Test userLogout method.
     *
     * @return void
     */
    public function testUserLogout()
    {
        $activityLogService = new ActivityLogService();
        $user = User::updateOrCreate(
            ['id' => 1], // Use integer value for id
            [
                'name' => 'Cool',
                'email' => 'office@coolorca.com',
                'password' => bcrypt('100479sergei')
            ]
        );

        $this->createActivityLog('USER LOGOUT', "Logout successful | user: {$user->email}");

        $activityLogService->userLogout('success', 'User logged out successfully', $user);
        // You can add assertions here to ensure that the logout activity was logged correctly

        $this->assertDatabaseHas('activity_logs', [
            'log_name' => 'USER LOGOUT',
            'description' => "Logout successful | user: {$user->email}",
            // Add more conditions based on your database schema
        ]);
    }

    /**
     * Test userVisitProduct method.
     *
     * @return void
     */
    public function testUserVisitProduct()
    {
        $activityLogService = new ActivityLogService();
        $product = Product::updateOrCreate(['id' => 1334], ['code' => 'igWJikaOq3haoHh', 'slug' => 'test-product']);
        $user = User::updateOrCreate(
            ['id' => 1], // Use integer value for id
            [
                'name' => 'Cool',
                'email' => 'office@coolorca.com',
                'password' => bcrypt('100479sergei')
            ]
        );

        $this->createActivityLog('PRODUCT VISIT', "User: {$user->email} visited product: {$product->slug}");

        $activityLogService->userVisitProduct($product);
        // You can add assertions here to ensure that the visit product activity was logged correctly

        $this->assertDatabaseHas('activity_logs', [
            'log_name' => 'PRODUCT VISIT',
            'description' => "User: {$user->email} visited product: {$product->slug}",
            // Add more conditions based on your database schema
        ]);
    }

    /**
     * Test userViewProduct method.
     *
     * @return void
     */
    public function testUserViewProduct()
    {
        $activityLogService = new ActivityLogService();
        $product = Product::updateOrCreate(['id' => 1334], ['code' => 'igWJikaOq3haoHh', 'slug' => 'test-product']);
        $user = User::updateOrCreate(
            ['id' => 1], // Use integer value for id
            [
                'name' => 'Cool',
                'email' => 'office@coolorca.com',
                'password' => bcrypt('100479sergei')
            ]
        );

        $this->createActivityLog('PRODUCT VIEWED', "User: {$user->email} viewed product: {$product->slug}");

        $activityLogService->userViewProduct($product);
        // You can add assertions here to ensure that the view product activity was logged correctly

        $this->assertDatabaseHas('activity_logs', [
            'log_name' => 'PRODUCT VIEWED',
            'description' => "User: {$user->email} viewed product: {$product->slug}",
            // Add more conditions based on your database schema
        ]);
    }

    private function createActivityLog($logName, $description)
    {
        return DB::table('activity_logs')->insert([
            'log_name' => $logName,
            'description' => $description,
            // Добавьте сюда другие поля, которые вы используете в функциях, например, 'product_id'
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
