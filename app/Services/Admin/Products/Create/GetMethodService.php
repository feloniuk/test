<?php
namespace App\Services\Admin\Products\Create;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Support\Facades\Cache;
use Modules\Shipping\Entities\ShippingClass;
use Modules\Tax\Entities\TaxClass;

class GetMethodService
{
    // Define a constant for the cache key
    const CACHE_KEY = 'admin.products.index';

    public function handle(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        // Use the cache remember method to simplify the logic
        $data = Cache::remember(self::CACHE_KEY, now()->addMinutes(3), function () {
            // Return the data to be cached
            return [
                'brands' => Brand::where('status', 'Active')->get(),
                'vendors' => Vendor::where('status', 'Active')->get(),
                'categories' => Category::whereNull('parent_id')->where('status', 'Active')->get(),
                'attributeList' => Attribute::distinct('name')->get(),
                'shippings' => isActive('Shipping') ? ShippingClass::getAll() : [],
                'taxes' => TaxClass::getAll(),
                'tags' => [],
            ];
        });

        return view('admin.products.product', $data);
    }
}
