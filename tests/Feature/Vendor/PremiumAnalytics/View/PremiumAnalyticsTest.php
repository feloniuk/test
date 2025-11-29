<?php

namespace Vendor\PremiumAnalytics\View;

use App\DataTables\PremiumAnalyticListDataTable;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\Admin\PrmiumAnalytics\View\PremiumAnalyticsService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use stdClass;

class PremiumAnalyticsTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_vendorGetStatusPremiumAnalytics()
    {
        $user = User::updateOrCreate(
            ['id' => 1], // Use integer value for id
            [
                'name' => 'Cool',
                'email' => 'office@coolorca.com',
                'password' => bcrypt('100479sergei')
            ]
        );

        $response = $this->actingAs($user)
            ->withSession(['banned' => false])
            ->get('/vendor/premium_analytics');

        $response->assertStatus(200);
    }

    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_vendorItCanRenderDatatableAjax()
    {
        $dataTable = new PremiumAnalyticListDataTable();
        $response = $dataTable->ajax();

        $jsonResponse = json_decode($response->content(), true);

        $this->assertArrayHasKey('draw', $jsonResponse);
        $this->assertArrayHasKey('recordsTotal', $jsonResponse);
        $this->assertArrayHasKey('recordsFiltered', $jsonResponse);
        $this->assertArrayHasKey('data', $jsonResponse);
    }

    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_vendorItCanGenerateDatatableHtml()
    {
        $dataTable = new PremiumAnalyticListDataTable();
        $html = $dataTable->html();

        $this->assertInstanceOf(\Yajra\DataTables\Html\Builder::class, $html);
    }

    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_vendorItCanQueryData()
    {
        // Insert necessary data in the database
        // e.g., create vendors, products, and order details

        $dataTable = new PremiumAnalyticListDataTable();
        $query = $dataTable->query();

        // Ensure that the query returns results as expected
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Builder::class, $query);

    }

    /**
     * Test getting analytics for a product.
     *
     * @return void
     */
    public function test_vendorGetStatusPremiumAnalyticsView()
    {
        $user = User::updateOrCreate(
            ['id' => 1], // Use integer value for id
            [
                'name' => 'Cool',
                'email' => 'office@coolorca.com',
                'password' => bcrypt('100479sergei')
            ]
        );

        $response = $this->actingAs($user)
            ->withSession(['banned' => false])
            ->get('/vendor/premium_analytics/view/FPeIR6FOjbKzJMA');

        $response->assertStatus(200);
    }

    /**
     * Test getting analytics for a product.
     *
     * @return void
     */
    public function testVendorGetAnalytics()
    {
        // Create necessary data in the database
        // Create necessary data in the database
        $orderDetail = OrderDetail::updateOrCreate(
            ['id' => 33]
        );

        // Create necessary mocks
        $service = new PremiumAnalyticsService();

        // Call the method
        $analytics = $service->getAnalytics($orderDetail->product->code);

        // Assertions
        $this->assertInstanceOf(OrderDetail::class, $analytics);
        $this->assertNotNull($analytics->product);
        // Add more assertions based on your expectations
        // For example:
        $this->assertNotEmpty($analytics->vendor);
        $this->assertIsNumeric($analytics->quantity);
    }

    /**
     * Test getProductRating function.
     *
     * @return void
     */
    public function testVendorGetProductRating()
    {
        // Create necessary data
        $orderDetail = OrderDetail::updateOrCreate(['id' => 33]);
        Review::updateOrCreate(['product_id' => 1332, 'rating' => 5]);

        $service = new PremiumAnalyticsService();
        $rating = $service->getProductRating($orderDetail);

        $this->assertEquals(5, $rating);
    }

    /**
     * Test getSalePrice function.
     *
     * @return void
     */
    public function testVendorGetSalePrice()
    {
        // Create necessary data
        $orderDetail = OrderDetail::updateOrCreate(['id' => 33], [
            'price' => 33,
            'quantity' => 5,
        ]);

        $service = new PremiumAnalyticsService();
        $salePrice = $service->getSalePrice($orderDetail);

        $this->assertEquals(33, $salePrice);
    }

    /**
     * Test getCountRefund function.
     *
     * @return void
     */
    public function testVendorGetCountRefund()
    {
        // Create necessary data
        $orderDetail = OrderDetail::updateOrCreate(['id' => 33], [
            'product_id' => 1332,
            'order_status_id' => 7
        ]);

        $service = new PremiumAnalyticsService();
        $countRefund = $service->getCountRefund($orderDetail);

        $this->assertEquals(1, $countRefund);
    }

    /**
     * Test getCountRefund function.
     *
     * @return void
     */
    public function testVendorGetCountCancelled()
    {
        // Create necessary data
        $orderDetail = OrderDetail::updateOrCreate(['id' => 33], ['product_id' => 1332, 'order_status_id' => 6]);

        $service = new PremiumAnalyticsService();
        $countCancelled = $service->getCountCancelled($orderDetail);

        $this->assertEquals(1, $countCancelled);
    }

    /**
     * Test getProductCartQuantity function.
     *
     * @return void
     */
    public function testVendorGetProductCartQuantity()
    {
        // Create a mock premium analytics object
        $premiumAnalytics = new stdClass();
        $premiumAnalytics->product_id = 1332;

        // Create a mock cart data for testing
        $mockCartData = [
            1 => [
                1332 => [
                    'quantity' => 3,
                ],
                1334 => [
                    'quantity' => 2,
                ],
            ],
            26 => [
                1332 => [
                    'quantity' => 1,
                ],
            ],
            27 => [
            ],
            28 => [
            ],
        ];

        // Mock the Cache facade
        Cache::shouldReceive('get')->with('coolorca_cache.cart.1')->andReturn($mockCartData[1])->atLeast()->once();
        Cache::shouldReceive('get')->with('coolorca_cache.cart.26')->andReturn($mockCartData[26])->atLeast()->once();
        Cache::shouldReceive('get')->with('coolorca_cache.cart.27')->andReturn($mockCartData[27])->atLeast()->once();
        Cache::shouldReceive('get')->with('coolorca_cache.cart.28')->andReturn($mockCartData[28])->atLeast()->once();

        // Create an instance of the PremiumAnalyticsService
        $premiumAnalyticsService = new PremiumAnalyticsService();

        // Call the getProductCartQuantity method
        $productQuantity = $premiumAnalyticsService->getProductCartQuantity($premiumAnalytics);

        // Assert that the product quantity matches the expected result
        $this->assertEquals(4, $productQuantity);
    }


    /**
     * Test getCountVisitedProduct function.
     *
     * @return void
     */
    public function testVendorGetCountVisitedProduct()
    {
        // Создаем тестовые продукты и записи в activity_logs для посещения продуктов
        $product1 = Product::updateOrCreate(['id' => 1332], ['code' => 'FPeIR6FOjbKzJMA', 'slug' => 'test-test']);
        $product2 = Product::updateOrCreate(['id' => 1334], ['code' => 'igWJikaOq3haoHh', 'slug' => 'test-product']);

        // Создаем записи в activity_logs для посещения продуктов
        // В реальной жизни это может быть выполнено через функцию userVisitProduct
        $this->createActivityLog('PRODUCT VISIT', "User visited product: {$product1->slug}", 1332, '{"referer":"https://www.facebook.com/"}');
        $this->createActivityLog('PRODUCT VISIT', "User visited product: {$product2->slug}", 1334, '{"referer":"https://www.facebook.com/"}');
        $this->createActivityLog('PRODUCT VISIT', "Guest visited product: {$product1->slug}", 1332, '{"referer":"https://www.facebook.com/"}');

        // Создаем объект $premium_analytics для передачи в функцию
        $premium_analytics = (object)['product' => $product1];
        $premium_analytics2 = (object)['product' => $product2];

        $analyticsService = new PremiumAnalyticsService();

        // Проверяем количество посещенных продуктов пользователем
        $countVisitedProduct1 = $analyticsService->getCountVisitProduct($premium_analytics);
        $this->assertEquals(2, $countVisitedProduct1);

        // Проверяем количество посещенных продуктов в целом (пользователь + гость)
        $countVisitedProduct2 = $analyticsService->getCountVisitProduct($premium_analytics2);
        $this->assertEquals(1, $countVisitedProduct2);
    }

    /**
     * Test getCountViewedProduct function.
     *
     * @return void
     */
    public function testVendorGetCountViewedProduct()
    {
        // Создаем тестовые продукты и записи в activity_logs для посещения продуктов
        $product1 = Product::updateOrCreate(['id' => 1332], ['code' => 'FPeIR6FOjbKzJMA', 'slug' => 'test-test']);
        $product2 = Product::updateOrCreate(['id' => 1334], ['code' => 'igWJikaOq3haoHh', 'slug' => 'test-product']);

        // Создаем записи в activity_logs для посещения продуктов
        // В реальной жизни это может быть выполнено через функцию userVisitProduct
        $this->createActivityLog('PRODUCT VIEWED', "User viewed product: {$product1->slug}", 1332, '{"referer":"https://www.facebook.com/"}');
        $this->createActivityLog('PRODUCT VIEWED', "User viewed product: {$product2->slug}", 1334, '{"referer":"https://www.facebook.com/"}');
        $this->createActivityLog('PRODUCT VIEWED', "Guest viewed product: {$product1->slug}", 1332, '{"referer":"https://www.facebook.com/"}');

        // Создаем объект $premium_analytics для передачи в функцию
        $premium_analytics = (object)['product' => $product1];
        $premium_analytics2 = (object)['product' => $product2];

        $analyticsService = new PremiumAnalyticsService();

        // Проверяем количество посещенных продуктов пользователем
        $countVisitedProduct1 = $analyticsService->getCountViewedProduct($premium_analytics);
        $this->assertEquals(2, $countVisitedProduct1);

        // Проверяем количество посещенных продуктов в целом (пользователь + гость)
        $countVisitedProduct2 = $analyticsService->getCountViewedProduct($premium_analytics2);
        $this->assertEquals(1, $countVisitedProduct2);
    }


    /**
     * Test getVendorCountViewedProduct function.
     *
     * @return void
     */
    public function testVendorGetSocialNetworks()
    {
        // Create necessary data
        $product = Product::updateOrCreate(['id' => 1332], ['code' => 'FPeIR6FOjbKzJMA', 'slug' => 'test-test']);

        $this->createActivityLog('PRODUCT VISIT', "User visited product: {$product->slug}", "{$product->id}", '{"referer":"https://www.facebook.com/"}');

        // Create an instance of PremiumAnalyticsService
        $analyticsService = new PremiumAnalyticsService();

        // Call the getSocialNetworks method
        $socialNetworks = $analyticsService->getSocialNetworks($product);

        $this->assertIsArray($socialNetworks);

        $this->assertCount(9, $socialNetworks);
        $this->assertArrayHasKey('facebook', $socialNetworks);
        $this->assertArrayHasKey('instagram', $socialNetworks);
        $this->assertArrayHasKey('telegram', $socialNetworks);
        $this->assertArrayHasKey('whatsapp', $socialNetworks);
        $this->assertArrayHasKey('linkedin', $socialNetworks);
        $this->assertArrayHasKey('pinterest', $socialNetworks);
        $this->assertArrayHasKey('tiktok', $socialNetworks);
        $this->assertArrayHasKey('twitter', $socialNetworks);
        $this->assertArrayHasKey('youtube', $socialNetworks);
    }

    // Вспомогательная функция для создания записи в activity_logs
    private function createActivityLog($logName, $description, $product_id, $properties = null)
    {
        return DB::table('activity_logs')->insert([
            'log_name' => $logName,
            'description' => $description,
            'subject_type' => 'App\\Models\\Product',
            'subject_id' => $product_id,
            'properties' => $properties,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
