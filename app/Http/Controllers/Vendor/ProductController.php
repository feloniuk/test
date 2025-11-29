<?php

namespace App\Http\Controllers\Vendor;

use App\DataTables\VendorProductDataTable;
use App\Http\Controllers\Controller;
use App\Http\Resources\AjaxSelectSearchResource;
use App\Http\Resources\ProductResource;
use App\Models\{
    Brand,
    BrandRequest,
    BrandVendor,
    Category,
    ListingQuantity,
    PremiumTool,
    Product,
    ProductCategory,
    ShippingRefund,
    User,
    Vendor,
    VendorUser,
    Attribute,
    ProductMeta,
    Tag
};
use App\Services\Actions\Facades\VendorProductActionFacade as VendorProductAction;
use App\Services\Category\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Lang;
use Modules\Shipping\Entities\ShippingClass;
use Modules\Tax\Entities\TaxClass;
use Illuminate\Support\Facades\DB;
use App\Jobs\ProductsAllUpdateJob;

class ProductController extends Controller
{

    /**
     * Product List
     * @param ProductListDataTable $dataTable
     * @return mixed
     */
    public function index(VendorProductDataTable $dataTable)
    {
        $vendorId = optional(auth()->user()->vendor())->vendor_id;
        if (is_null($vendorId)) {
            abort(403);
        }
        $vendor_role = auth()->user()->roles->first();

        $data['productBrands']     = Product::join("brands", "products.brand_id", "brands.id")
            ->where("products.vendor_id", $vendorId)
            ->selectRaw("brands.name, brands.id")
            ->distinct()
            ->get();
        $data['productCategories'] = ProductCategory::join("categories", "product_categories.category_id", "categories.id")
            ->join("products", "products.id", "product_categories.product_id")
            ->where("products.vendor_id", $vendorId)
            ->selectRaw("categories.name, categories.id")
            ->distinct()
            ->get();
        $data['premium_analytic']  = DB::table('premium_tool_transactions')
            ->join('premium_tools', 'premium_tool_transactions.premium_tool_id', '=', 'premium_tools.id')
            ->select('premium_tool_transactions.*')
            ->where('premium_tool_transactions.vendor_id', '=', $vendorId)
            ->where('premium_tool_transactions.trial_period', '>', date('Y-m-d H:i:s'))
            ->where('premium_tools.type', '=', PremiumTool::TYPE_PREMIUM_ANALYTIC)
            ->first();

        $data['categories'] = Category::getAll()->whereNull('parent_id')->where('status', 'Active');

//        $gpt_chat_status = DB::table('premium_tool_transactions')
//            ->join('premium_tools', 'premium_tool_transactions.premium_tool_id', '=', 'premium_tools.id')
//            ->select('premium_tool_transactions.*')
//            ->where('premium_tool_transactions.vendor_id', '=', $vendorId)
//            ->where('premium_tool_transactions.trial_period', '>', date('Y-m-d H:i:s'))
//            ->where('premium_tools.type', '=', PremiumTool::TYPE_GPT_ADD_PRODUCT)
//            ->first();

        $openaiSettings = \Modules\OpenAI\Entities\OpenAI::first();
        $data['gpt_chat']      = 1;

        if($vendor_role->slug === 'super-admin') {
           $data['openai_status'] = 1;
        } else {
          $data['openai_status'] = $openaiSettings && $openaiSettings->data->status == 1 ? 1 : 0;
        }


        return $dataTable->render('vendor.product.index', $data);
    }

    public function createProduct(Request $request)
    {
        $vendor = auth()->user()->vendor()->vendor;

        if (!$vendor || !$vendor->id) {
            if ($request->wantsJson()) {
                return $this->notFoundResponse([], __('Vendor not found.'));
            } else {
                Session::flash('fail', __('Vendor not found.'));
                return redirect()->route('vendor.products');
            }
        }

        $vendor_id = $vendor->id;

        $total_count = Product::where('vendor_id', $vendor_id)->sum('total_stocks');
        $listings    = ListingQuantity::join('premium_tool_transactions', 'listing_quantitys.premium_tool_transaction_id', '=', 'premium_tool_transactions.id')
            ->where('listing_quantitys.vendor_id', $vendor_id)
            ->where('premium_tool_transactions.payment_status', 'Paid')
            ->select('listing_quantitys.*')
            ->first();

        $user        = auth()->user();
        $user_id     = $user->id;
        $vendor      = $user->vendors->first();
        $vendor_plan = $vendor->plan;
        $plan_id     = $vendor->plan_id;
        $vendor_role = auth()->user()->roles->first();

        if ($listings) {
            $stock_limit = $vendor_plan->stock_limit + $listings->stock_limit;
        } else {
            $stock_limit = $vendor_plan->stock_limit;
        }

        if ($total_count >= $stock_limit && $vendor_role->slug !== 'super-admin') {
            if ($request->wantsJson()) {
                return $this->notFoundResponse([], __('Your plan does not allow you to create more products'));
            } else {
                Session::flash('fail', __('Your plan does not allow you to create more products.'));
                return redirect()->route('vendor.products');
            }
        }

        if ($request->isMethod('get')) {
            if ($user->role()->slug == 'super-admin') {
                $data['brands'] = Brand::where('status', 'Active')
                    ->where('vendor_id', $vendor->id)
                    ->get();
            } else {
                $brand_vendors  = BrandRequest::where('vendor_id', $vendor->id)
                    ->where('verify', 1)
                    ->get();
                $brand_ids      = $brand_vendors->pluck('brand_id')->toArray();
                $data['brands'] = Brand::where('status', 'Active')
                    ->whereIn('id', $brand_ids)
                    ->get();
            }


            $data['vendors'] = Vendor::getAll()->where('status', 'Active');

            $data['categories'] = Category::whereNotIn('id', function ($query) use ($plan_id) {
                    $query->select('category_id')
                    ->from('plan_categories')
                    ->where('plan_id', $plan_id);
                })
                ->whereNull('parent_id')
                ->where('status', 'Active')
                ->get();

            $data['attributeList'] = Attribute::getAll()->unique('name');
            if (isActive('Shipping')) {
                $data['shippings']        = ShippingClass::getAll();
                $data['shipping_refunds'] = ShippingRefund::all();
            }

            $data['taxes']    = TaxClass::where('user_id', $user_id)
                ->orWhere('slug', 'standard')
                ->get();
            $data['gpt_chat'] = DB::table('premium_tool_transactions')
                ->join('premium_tools', 'premium_tool_transactions.premium_tool_id', '=', 'premium_tools.id')
                ->select('premium_tool_transactions.*')
                ->where('premium_tool_transactions.vendor_id', '=', $vendor_id)
                ->where('premium_tool_transactions.trial_period', '>', date('Y-m-d H:i:s'))
                ->where('premium_tools.type', '=', PremiumTool::TYPE_GPT_ADD_PRODUCT)
                ->first();
            $data['vendor']   = $vendor;
            $data['tags']     = [];
            return view('vendor.product.product', $data);
        }

        $product = Product::create([
                'name'      => $request->name ?? 'Untitled product',
                'status'    => 'Draft',
                'vendor_id' => $vendor->id,
        ]);

        (new ProductCategory)->store([
            'product_id'  => $product->id,
            'category_id' => 1
        ]);

        $request->request->add([
            'permalink' => $product->name,
            'code'      => $product->code,
        ]);
        $response = VendorProductAction::execute('updatePermalink', $request);

        if ($request->action) {
            $response = VendorProductAction::execute($request->action, $request);
            if (!$response instanceof JsonResponse) {
                return $response;
            }
        }

        $data = json_decode($response->getContent(), true);

        $product = Product::where('id', $product->id)->first();

        $data['response']['url'] = route('vendor.product.edit-action', ['code' => $product->code]);

        $data['response']['permalink'] = $product->slug;

        $data['response']['previewUrl'] = route('site.productDetails', ['slug' => $product->slug]);

        $data['response']['name'] = $product->name;

        $response->setContent(json_encode($data));

        return $response;
    }

    public function editProductAction(Request $request)
    {
        /**
         * Action names
         * 1. update_product_basic_info
         * 2. add_new_attribute
         * 3. get_attributes
         * 4. add_product_variation
         * 5. save-_product_variation
         * 6. get_attribute_form
         * 7. load_product_variations
         * 8. update_tags
         */
        if (!$request->action) {
            return $this->unprocessableResponse([], __('Action name required.'));
        }

        return VendorProductAction::execute($request->action, $request);
    }

    public function edit(Request $request)
    {
        $user    = auth()->user();
        $vendor  = $user->vendors->first();
        $plan_id = $vendor->plan_id;
        $product = VendorProductAction::editModeOn()->execute('getProductWithAttributeAndVariations', $request);

        if (!$product || $product instanceof JsonResponse) {
            Session::flash('fail', __('Product not found.'));
            return redirect()->route('vendor.products');
        }

        $vendor = auth()->user()->vendor();
        if (!$vendor || !$vendor->vendor_id || $product->vendor_id != $vendor->vendor_id) {
            abort(403);
        }

        /**
         * Product edit code
         */
        $upsaleId          = $product->getUpSaleIds();
        $crossSaleId       = $product->getCrossSaleIds();
        $relatedProductIds = $product->getRelatedProductIds();
        $groupedId         = $product->getGroupedProductIds();

        $relatedIds = array_unique(array_merge(
                $upsaleId,
                $crossSaleId,
                $relatedProductIds,
                $groupedId
        ));

        $productsCollection = Product::whereIn('id', $relatedIds)->get();

        $data['productUpsells'] = $productsCollection->whereIn('id', $upsaleId)->pluck('name', 'id')->toArray();

        $data['productCrossSells'] = $productsCollection->whereIn('id', $crossSaleId)->pluck('name', 'id')->toArray();

        $data['productRelatedProducts'] = $productsCollection->whereIn('id', $relatedProductIds)->pluck('name', 'id')->toArray();

        $data['groupedProducts'] = $productsCollection->whereIn('id', $groupedId)->pluck('name', 'id')->toArray();

        $data['attributeList'] = Attribute::getAll()->unique('name');

        $data['product'] = $product;

        // Old codes
        $data['vendors'] = Vendor::getAll()->where('status', 'Active');
        $data['taxes']   = TaxClass::where('user_id', $user->id)
            ->orWhere('slug', 'standard')
            ->get();
        $data['brands']  = Brand::getAll()->where('status', 'Active');
        if (isActive('Shipping')) {
            $data['shippings']        = ShippingClass::getAll();
            $data['shipping_refunds'] = ShippingRefund::all();
        }

        //product tag
        $data['tags'] = $product->tags()->pluck('name', 'id')->toArray();

        // Category options
        $category = Category::getAll()->where('id', optional($product->productCategory)->category_id)->first();

        $parent[] = !empty($category) ? $category->name : null;

        $parentId[] = !empty($category) ? $category->id : null;

        while (1) {
            if (!empty($category->category)) {
                $category   = $category->category;
                $parent[]   = $category->name;
                $parentId[] = $category->id;
            } else {
                break;
            }
        }

        if (is_array($parent) && count($parent) > 0) {
            $parent   = array_reverse($parent);
            $parentId = array_reverse($parentId);
            $parent   = implode(" / ", $parent);
        }

        $data['parentCategory']   = $parent;
        $data['parentCategoryId'] = $parentId;

        $data['categories'] = Category::whereNotIn('id', function ($query) use ($plan_id) {
                $query->select('category_id')
                ->from('plan_categories')
                ->where('plan_id', $plan_id);
            })
            ->whereNull('parent_id')
            ->where('status', 'Active')
            ->get();
        return view('vendor.product.product', $data);
    }

    public function findProductAjaxQuery(Request $request)
    {
        if (!$vendor = $this->getVendor()) {
            return false;
        }

        $qString = $request->q;

        $productCode = $request->code;

        $result = Product::select('id', 'name')
            ->where('vendor_id', $vendor->vendor_id)
            ->where(
                function ($query) use ($qString) {
                    $query->whereBeginsWith('name', $qString)
                    ->orWhereLike('name', $qString)
                    ->orWhereBeginsWith('slug', $qString)
                    ->orWhereLike('slug', $qString);
                }
            )
            ->published()
            ->isAvailable()
            ->notVariation()
            ->limit(Product::getLimit());

        if ($productCode) {
            $result->where("code", "!=", $productCode);
        }

        $result = $result->get();

        return AjaxSelectSearchResource::collection($result);
    }

    public function findTagsAjaxQuery(Request $request)
    {
        $result = Tag::whereLike('name', $request->q)->limit(Product::getLimit())->get();
        return AjaxSelectSearchResource::collection($result);
    }

    public function productJson(Request $request)
    {
        $product = Product::where('code', $request->code)->first();
        return new ProductResource($product);
    }

    public function deleteProduct(Request $request)
    {
        $product = Product::whereCode($request->code)->first();
        if (!$product) {
            Session::flash('fail', __('Something went wrong. Product not found.'));
            return back();
        }
        $product->delete();
        Session::flash('success', __('Product has been trashed.'));
        return redirect()->route('vendor.products');
    }

    public function forceDeleteProduct(Request $request)
    {
        $product = Product::withTrashed()->whereCode($request->code)->first();
        if (!$product) {
            Session::flash('fail', __('Something went wrong. Product not found.'));
            return back();
        }
        $productIds = Product::withTrashed()->where('parent_id', $product->id)->get()->pluck('id')->toArray();
        if (count($productIds) > 0) {
            Product::withTrashed()->whereIn('id', $productIds)->delete();
        }
        array_push($productIds, $product->id);
        $product->forceDelete();
        ProductMeta::whereIn('product_id', $productIds)->delete();
        Session::flash('success', __('Product deleted permanently.'));
        return redirect()->route('product.index');
    }

    private function getVendor()
    {
        $vendor = auth()->user()->vendor();

        return $vendor ?? null;
    }

    /**
     * find downloadable products
     *
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function findDownloadProducts(Request $request)
    {
        $products = Product::published()->isAvailable()->whereLike('name', $request->q)->where('vendor_id', auth()->user()->vendor()->vendor_id)->whereHas('metadata', function ($query) {
                $query->where('key', 'meta_downloadable')->where('value', 1);
            })->limit(10)->get();

        return AjaxSelectSearchResource::collection($products);
    }

    public function productProcentPrice(Request $request)
    {
        return $this->response([
                'price' => VendorProductAction::calcPrice($request->price, $request->category_id),
        ]);
    }

    public function updateAi(Request $request)
    {
        $this->count_product_up = 0;
        $vendorId               = optional(auth()->user()->vendor())->vendor_id;

        if (empty($vendorId)) {
            return $this->badRequestResponse(['error' => 'vendorId'], 'error vendorId');
        }

        if (empty($request->category_id)) {
            return $this->badRequestResponse(['error' => 'categoryId'], 'error categoryId');
        }

        $categoryIds = $this->getLastDescendants($request->category_id);

        $count_product_up = 0;

        Product::select('product_categories.category_id', 'products.*')
            ->join('product_categories', 'products.id', '=', 'product_categories.product_id')
            ->whereIn('product_categories.category_id', $categoryIds)
            ->where('products.vendor_id', $vendorId)
//            ->published()
            ->isAvailable()
            ->chunk(500, function ($products) use (&$count_product_up) {

                ProductsAllUpdateJob::dispatch($products)->onQueue('product_all_update');
//                ProductsAllUpdateJob::dispatchNow($products);
                $count_product_up += count($products);

        });

        return $this->okResponse([],
            Lang::get('messages.oupen_ai_categoris_notification.success', ['count' => $count_product_up]));
    }

    /**
     * Retrieve the IDs of the last descendants for a given category.
     *
     * @param int   $category_id     The ID of the category to start the search from.
     * @param int   $level           The current depth level in the category hierarchy.
     * @param array $allDescendants  An array to store the IDs of the last descendants.
     *
     * @return array  The array containing the IDs of the last descendants.
     */
    private function getLastDescendants($category_id, $level = 0, $allDescendants = [])
    {
        $children = CategoryService::getChildCategory($category_id, 0, true);

        if (count($children) === 0 || $level === 2) {
            $allDescendants[] = $category_id;
        } else {
            foreach ($children as $child) {
                if (empty($child['child'])) {
                    $allDescendants[] = $child['id'];
                } else {
                    $allDescendants = $this->getLastDescendants($child['id'], $level + 1, $allDescendants);
                }
            }
        }
        return $allDescendants;
    }
}
