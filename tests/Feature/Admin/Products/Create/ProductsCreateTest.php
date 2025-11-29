<?php

namespace Tests\Feature\Admin\Products\Create;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Services\Admin\Products\Create\GetMethodService;

use Illuminate\Support\Facades\Cache;

use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Vendor;
class ProductsCreateTest extends TestCase
{

    public function testHandleMethod()
    {
        // Mock the Cache facade to avoid calling the actual cache during the test
        Cache::shouldReceive('remember')->andReturn([
            'brands' => [
                new Brand(['name' => 'Brand 1', 'status' => 'Active']),
                new Brand(['name' => 'Brand 2', 'status' => 'Active']),
                // Add more mock brands as needed
            ],
            'vendors' => [
                new Vendor(['name' => 'Vendor 1', 'status' => 'Active']),
                new Vendor(['name' => 'Vendor 2', 'status' => 'Active']),
                // Add more mock vendors as needed
            ],
            'categories' => [
                new Category(['name' => 'Category 1', 'status' => 'Active']),
                new Category(['name' => 'Category 2', 'status' => 'Active']),
                // Add more mock categories as needed
            ],
            'attributeList' => [
                new Attribute(['name' => 'Attribute 1']),
                new Attribute(['name' => 'Attribute 2']),
                // Add more mock attributes as needed
            ],
            'shippings' => [
                new ShippingClass(['name' => 'Shipping 1']),
                new ShippingClass(['name' => 'Shipping 2']),
                // Add more mock shippings as needed
            ],
            'taxes' => [
                new TaxClass(['name' => 'Tax 1']),
                new TaxClass(['name' => 'Tax 2']),
                // Add more mock taxes as needed
            ],
            'tags' => [],
        ]);

        // Execute the handle method of GetMethodService
        $getMethodService = new GetMethodService();
        $result = $getMethodService->handle();

        // Assert that the view is returned with the correct data
        $this->assertInstanceOf(\Illuminate\Contracts\View\View::class, $result);
        $this->assertArrayHasKey('brands', $result->getData());
        $this->assertArrayHasKey('vendors', $result->getData());
        $this->assertArrayHasKey('categories', $result->getData());
        $this->assertArrayHasKey('attributeList', $result->getData());
        $this->assertArrayHasKey('shippings', $result->getData());
        $this->assertArrayHasKey('taxes', $result->getData());
        $this->assertArrayHasKey('tags', $result->getData());

        // Add any other specific assertions based on the view data as needed
        // For example, you can check if each item in the 'brands', 'vendors', etc. arrays is an instance of the corresponding model.
    }

}
