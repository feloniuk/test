<?php

namespace App\Services\Dropshipping;

use App\Jobs\ProcessProductsFromCategoryJob;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\Actions\Facades\VendorProductActionFacade as VendorProductAction;
use App\Traits\ModelTraits\hasFiles;
use App\Traits\TelegramNotificationTrait;
use DateTime;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CjDropshippingService
{
    use HasFiles;
    use TelegramNotificationTrait;

    protected const URL = 'https://developers.cjdropshipping.com/api2.0/v1/';
    protected const PARAMS_ACCESS_TOKEN = 'authentication/getAccessToken';
    protected const PARAMS_REFRESH_TOKEN = 'authentication/refreshAccessToken';
    protected const PARAMS_GET_CATEGORIES = 'product/getCategory';
    protected const PARAMS_GET_PRODUCT_LIST = 'product/list';
    protected const PARAMS_GET_PRODUCT_DETAILS = 'product/query';
    protected const PARAMS_GET_VARIANTS_PRODUCT = 'product/variant/query';
    protected const PARAMS_GET_VARIANT_STOCK = 'product/stock/queryByVid';
    protected const ORDER = 'shopping/order/';
    protected const LOGISTIC = 'logistic/';

    /**
     * @var PendingRequest
     */
    private $http_client;

    public function __construct(PendingRequest $http_client)
    {
        $this->http_client = $http_client;
    }

    /**
     * Request to CJ API
     * POST: https://developers.cjdropshipping.com/api2.0/v1/<optional>
     * @take: $to as string and $header_params as array of --data-raw
     * @param $to
     * @param $header_params
     * @param null $data
     * @return PromiseInterface|Response : \GuzzleHttp\Promise\PromiseInterface|\Illuminate\Http\Client\Response
     * @throws RequestException
     */

    public function requestAPI($to, $header_params, $data = null )
    {
        if( $data != null ) {

            $access_token_data = $this->getAccessToken();

            return $this->http_client->withHeaders([
                'CJ-Access-Token' => $access_token_data['data']['accessToken'],
                'Accept' => 'application/json',
            ])->post(self::URL.$to, $header_params)->throw();
        }

        return $this->http_client->post(self::URL.$to, $header_params)->throw();
    }

    public static function freightCalculationShipping()
    {

    }

    /**
     * Request to CJ api
     * GET: https://developers.cjdropshipping.com/api2.0/v1/product/getCategory
     * @take: $access_token as string of --header
     * @param $to string for url, example 'product/getCategory'
     * @param null $params
     * @return PromiseInterface|Response : \GuzzleHttp\Promise\PromiseInterface|\Illuminate\Http\Client\Response
     * @throws GuzzleException
     * @throws RequestException
     */

    public function getRequestAPI(string $to, $params = null)
    {
        $client = new Client();
        $email = env('CJ_EMAIL');
        $password = env('CJ_PASSWORD');

        if ($params != null ){
            $response = $client->get(self::URL . $to, $params);
        } else {
            $access_token = $this->getAccessToken();

            $response = $client->get(self::URL . $to, [
                'headers' => [
                    'CJ-Access-Token' => $access_token['data']['accessToken'],
                ],
            ]);
        }

        $body = $response->getBody()->getContents();

        return json_decode($body, true);
    }

    /**
     * Get accessToken from cache or if it absent get it from createAccessToken method
     * @return PromiseInterface|Response : \GuzzleHttp\Promise\PromiseInterface|\Illuminate\Http\Client\Response
     * @throws RequestException
     */

    public function getAccessToken()
    {
        $CJ_cache_access_data = Cache::get('CJ_cache_accesses');

        if (!$CJ_cache_access_data){
            $CJ_cache_access_data = $this->createAccessToken();
        }

        if ( isset($CJ_cache_access_data['data']['accessTokenExpiryDate']) && $CJ_cache_access_data['data']['accessTokenExpiryDate'] != null ){
            // check expiry date
            $expiry_token_date = new DateTime($CJ_cache_access_data['data']['accessTokenExpiryDate']);
            $current_date = new DateTime();

            if ($expiry_token_date < $current_date) {
                // refresh token
                $this->refreshToken();
                // create new local token
                $CJ_cache_access_data = $this->createAccessToken();
                // notify by Telegram bot
                $this->sendTelegramNotification(" 🧐 Notice 🧐 \n changes in: CJ API \n access token refresh process started  \n code:   ".$CJ_cache_access_data['code']."\n "."cause:   ".$CJ_cache_access_data['message']."\n request_ID:   ".$CJ_cache_access_data['requestId']);
            }
        }


        return $CJ_cache_access_data;
    }

    /**
     * Create accessToken when it disappear from cache
     * POST: https://developers.cjdropshipping.com/api2.0/v1/authentication/getAccessToken
     * @params: email and APIkey
     * @response: array as access data
     * @return PromiseInterface|Response : \GuzzleHttp\Promise\PromiseInterface|\Illuminate\Http\Client\Response
     * @throws RequestException
     */

    public function createAccessToken()
    {
        $email = env('CJ_EMAIL');
        $password = env('CJ_PASSWORD');

        $response = $this->requestAPI(self::PARAMS_ACCESS_TOKEN, [
            'email' => $email,
            'password' => $password,
        ]);

        if ($response['result'] === false && $response['success'] === false){
            $this->sendTelegramNotification("⚠ Warning ⚠ \n error in: CJ API \n can not get token \n code:   ".$response['code']."\n "."cause:   ".$response['message']."\n request_ID:   ".$response['requestId']);
        } else {
            Cache::put('CJ_cache_accesses', $response, 60* 24 * 179);
        }

        return $response;
    }

    /**
     * Refresh api token by requestAPI method
     * POST: https://developers.cjdropshipping.com/api2.0/v1/authentication/refreshAccessToken
     * @return PromiseInterface|Response
     * @throws RequestException
     */
    public function refreshToken()
    {
        $to = 'authentication/refreshAccessToken';
        $CJ_cache_access_data = Cache::get('CJ_cache_access');
        $refresh_token = $CJ_cache_access_data['data']['refreshToken'];
        $response = $this->requestAPI(self::PARAMS_REFRESH_TOKEN, [
            'refreshToken' => $refresh_token,
        ]);

        return $response;
    }

    /**
     * Get categories by requestAPI method
     * GET: 'https://developers.cjdropshipping.com/api2.0/v1/product/getCategory'
     * @return PromiseInterface|Response
     * @throws GuzzleException
     * @throws RequestException
     */

    public function getCategories()
    {
        return $this->getRequestAPI(self::PARAMS_GET_CATEGORIES);
    }

    /**
     * Save categories from CJ API by dispatch queue
     * @param $category_id
     * @param $category_name
     * @param $cj_category_id
     * @param $parent_id
     * @return false|int
     */

    public function CategorySave($category_id, $category_name, $cj_category_id, $parent_id)
    {
        $category_data['id'] = $category_id;
        $category_data['name'] = $category_name;

        if (is_numeric($parent_id)) {
            $category_data['parent_id'] = (int)$parent_id;
            if ($category_data['parent_id'] == 0) {
                $category_data['parent_id'] = null;
            }
        } else {
            $category_data['parent_id'] = null;
        }

        $category_data['status'] = 'Active';
        $category_data['is_searchable'] = 1;
        $category_data['is_featured'] = 0;

        $category_data['slug'] = Str::slug(strtolower($category_data['name']), '-');
        $same_slug_count = Category::where('name', 'like', $category_data['slug'] . '%')->count();
        if ($same_slug_count > 0) {
            $category_data['slug'] = $category_data['slug'] . '-' . Str::before($category_data['slug'], '-') . $same_slug_count;
        }

        $maxValue = 1;
        if (!isset($parent_id)) {
            $maxValue += Category::getAll()->whereNull('parent_id')->max('order_by');
        } else {
            $maxValue += Category::getAll()->where('parent_id', $parent_id)->max('order_by');
        }
        $category_data['order_by'] = $maxValue;

        $category_data['sell_commissions'] = null;
        $category_data['title'] = null;
        $category_data['meta_description'] = null;
        $category_data['meta_keywords'] = null;
        $category_data['appear_on_page'] = 0;
        $category_data['external_id'] = $cj_category_id;

        $category = (new Category)->store(
            collect($category_data)->only('id', 'name', 'parent_id', 'status', 'is_searchable', 'is_featured', 'slug', 'order_by', 'sell_commissions', 'title', 'meta_description', 'meta_keywords', 'appear_on_page', 'external_id')
                ->toArray()
        );

        return $category;
    }

    /**
     * Save Products from CJ API by dispatch queue
     * @param $category_cj_id
     * @param $start_page
     * @return PromiseInterface|Response
     * @throws GuzzleException
     * @throws RequestException
     */

    public function getProductList($category_cj_id, $start_page)
    {
//        $start_page = 2;
//        $category_cj_id = '599DFE31-C6AD-42D2-93AA-762126BBA475';
        $date_from = '2023-03-01 00:00:00';
        $access_token_data = $this->getAccessToken();
        $yesterday_date = now()->subDay()->format('Y-m-d H:i:s');

        if ( !isset( $access_token_data['data']['accessToken'] ) ){
            $date_time = now()->format('Y-m-d H:i:s');
            \Log::channel('cj-api-error')->error( "Error in getting access token. Result of request: \n code: " . $access_token_data['code'] . " message: " . $access_token_data['message'] . " timestamp: " . $date_time);
        }

        $data = $this->getRequestAPI(self::PARAMS_GET_PRODUCT_LIST, [
            'query' => [
                'createTimeFrom'    =>  $date_from,
                'createTimeTo'      =>  $yesterday_date,
                'categoryId'        =>  $category_cj_id,
                'pageNum'           =>  $start_page,
            ],
            'headers' => [
                'CJ-Access-Token'   =>  $access_token_data['data']['accessToken'],
                'Content-Type'      =>   'application/json',
            ],
        ]);

        return $data;
    }

    /**
     * Get Products from CJ API by category cj id
     * @param $category_external_id
     * @param $category_name
     * @return array
     * @throws GuzzleException
     * @throws RequestException
     */

    public function getProductsFromCategory($category_external_id, $category_name){

        $start_page = 1;
        $max_attempts = 3;
        $wait_time = 2; // seconds
        $date_time = now()->format('Y-m-d H:i:s');

        // wait for next request in 1 per second
        sleep(2);
        $data = $this->getProductList($category_external_id, $start_page);
//        dd($data);

        if ( isset($data['data']['list']) && !empty( $data['data']['list'] ) ) {

            $finish_page = (int) ceil($data['data']['total'] / 10);
            $product_list = $data['data']['list'];
//            dd($product_list);

            // check if to much products -- make empty first data and change date for more fresh products
//            if ( $data['data']['total'] > 5000 ){
//                $product_list = [];
//                $date_from = '2023-01-01 00:00:00';
//            }

            if ( $start_page != $finish_page ){

                for ($page_num = $start_page + 1; $page_num <= $finish_page; $page_num++){
                    // wait for next request in 1 per second
                    sleep(1.5);
                    $next_data = $this->getProductList($category_external_id, $page_num);
//                    dd($product_list, $next_data);

                    if ( isset($next_data['data']['list']) && !empty( $next_data['data']['list'] ) ) {

                        $product_list = array_merge($product_list, $next_data['data']['list']);

                    } else {

                        $date_time = now()->format('Y-m-d H:i:s');
                        \Log::channel('cj-api-error')->error( "Error in second productList API request. Result of request: \n code: " . $data['code'] . " message: " . $data['message'] . " timestamp: " . $date_time . 'category_name: ' . $category_name . 'category_external_id= ' . $category_external_id );
                    }

                }

            }

        } else {

            if ( $data['message'] == 'Success' ) {
                \Log::channel('cj-api-error')->error( "Error in first productList API request. Result of request: \n code: " . $data['code'] . " message: " . $data['message'] . " timestamp: " . $date_time . 'category_name: ' . $category_name . 'category_external_id= ' . $category_external_id );
                return [];
            }

            $date_time = now()->format('Y-m-d H:i:s');
            \Log::channel('cj-api-error')->error( "Error in first productList API request. Empty response. Check Result of request: \n code: " . $data['code'] . " message: " . $data['message'] . " timestamp: " . $date_time . 'category_name: ' . $category_name . 'category_external_id= ' . $category_external_id );
            return [];
        }


            $date_time = now()->format('Y-m-d H:i:s');
            \Log::channel('cj-api-info')->info("Product list from category: " . $category_name . " | cj_category_id=" . $category_external_id . " \n  was merged successfully. Start add Products creating process to dispatch queue  | timestamp: " . $date_time );

            return $product_list;

    }


    /**
     * Create Product from CJ API as first loop in Draft
     * @param $product
     * @param $category_id
     * @return array
     */

    public function createEmptyProductFromApi ( $category )
    {
        $category_id = $category->id;
        $category_cj_id = $category->external_id;

        $products_array = $this->getProductsFromCategory($category->external_id, $category->name);

        // If products array is empty, repeat try after pause in 2 seconds, because sometimes API needs pause between requests
        if (empty($products_array)) {

            sleep(1.2);
            $products_array = $this->getProductsFromCategory($category->external_id, $category->name);

            // If products array is empty second time, mark task as failed
            if (empty($products_array)) {

                $date_time = now()->format('Y-m-d H:i:s');

                return [
                    'result'            =>  'no_products',
                    'category_ex_id'    =>  $category->external_id,
                    'category_name'     =>  $category->name,
                    'datetime'          =>  $date_time,
                ];

            } else {

                // save each product from current category as first creating to Draft
                foreach ($products_array as $product) {

                    // Get existing product with matching product_cj_id
                    $existing_product = Product::where('external_data->product_cj_id', $product['pid'])->first();
                    // If product exists, skip creation
                    if ( $existing_product ) {
                        continue;
                    }

                    $external_product_data = array(
                        'source' => 'CJ Storage',
                        'product_cj_id' => $product['pid'],
                        'product_name' => $product['productNameEn'],
                        'product_sku' => $product['productSku'],
                        'product_image' => $product['productImage'],
                        'product_weight' => $product['productWeight'],
                        'product_type' => $product['productType'],
                        'product_unit' => $product['productUnit'],
                        'category_name' => $product['categoryName'],
                        'listing_count' => $product['listingCount'],
                        'price' => $product['sellPrice'],
                        'remark' => $product['remark'],
                        'mark_status' => $product['addMarkStatus'],
                        'created' => $product['createTime'],
                        'is_video' => $product['isVideo'],
                        'sale_status' => $product['saleStatus'],
                        'listed_num' => $product['listedNum'],
                        'supplier_name' => $product['supplierName'],
                        'supplier_id' => $product['supplierId'],
                        'category_id' => $product['categoryId'],
                        'source_from' => $product['sourceFrom']
                    );

                    $result = HelperAPIService::createProduct( $product, $category->id, $external_product_data );

                    if ( $result == 'success' ){
                        $date_time = now()->format('Y-m-d H:i:s');

                        return [
                            'result'        =>  'success',
                            'product_name'  =>  $product['productNameEn'],
                            'datetime'      =>  $date_time,
                        ];
                    }

                }
            }

        }

    return [ 'result' => 'empty_array', 'details' => $products_array ];

    }


    /**
     * create final save variable products
     * @param $product_variants_data
     * @param $product_details_data
     * @return mixed
     */

    public function createDataAttributesString( $product_variants_data, $product_details_data ) {
        $attribute_position = 0;
        $first_custom_attribute_iteration = false;
        // add all attributes once before variable saving
        $data_attribute = '';
        //                 _method=DELETE&attribute_names%5B0%5D=                                                                   Color       &attribute_position%5B         0                 %5D=0&attribute_visibilities%5B        0                  %5D=          0                &attribute_visibilities%5B        0                  %5D=1&attribute_variations%5B           0               %5D=0
        $data_attribute = '_method=DELETE&attribute_names%5B' . $attribute_position . '%5D=' . $product_details_data['data']['productKeyEn'] . '&attribute_position%5B' . $attribute_position . '%5D=0&attribute_visibilities%5B' . $attribute_position . '%5D=' . $attribute_position . '&attribute_visibilities%5B' . $attribute_position . '%5D=1&attribute_variations%5B' . $attribute_position . '%5D=0';
//                              &attribute_variations%5B0%5D=1&attribute_values%5B        0                  %5D=Black
            $data_attribute .= '&attribute_variations%5B0%5D=1&attribute_values%5B' . $attribute_position . '%5D=';

        foreach ( $product_variants_data['data'] as $key => $variant ) {
            $data_attribute .= str_replace('+', '%20', urlencode( $variant['variantKey'] ) );
            if ($key !== array_key_last( $product_variants_data['data'] ) ) {
                $data_attribute .= '%7C';
            }
        }

        if ( isset( $product_details_data['data']['materialNameEnSet'] ) && $product_details_data['data']['materialNameEnSet'] != '' && !empty($product_details_data['data']['materialNameEnSet']) ){
            $attribute_position = $attribute_position + 1;
            //                  &_method=DELETE&attribute_names%5B           1               %5D=Material
            $data_attribute .= '&_method=DELETE&attribute_names%5B' . $attribute_position . '%5D=Material';
            //                  &attribute_position%5B           1               %5D=         1                 &attribute_visibilities%5B           1               %5D=0&attribute_visibilities%5B             1             %5D=1&attribute_variations%5B          1                %5D=0
            $data_attribute .= '&attribute_position%5B' . $attribute_position . '%5D=' . $attribute_position . '&attribute_visibilities%5B' . $attribute_position . '%5D=0&attribute_visibilities%5B' . $attribute_position . '%5D=1&attribute_variations%5B' . $attribute_position . '%5D=0';
                              //&attribute_variations%5B1%5D=1&attribute_values%5B          1                %5D=Plastic
            $data_attribute .= '&attribute_variations%5B1%5D=0&attribute_values%5B' . $attribute_position . '%5D=';
            foreach ( $product_details_data['data']['materialNameEnSet'] as $key => $material ){
                $data_attribute .= str_replace('+', '%20', urlencode( $material ) );
                if ($key !== array_key_last( $product_details_data['data']['materialNameEnSet'] ) ) {
                    $data_attribute .= '%7C';
                }
            }
        }

        if ( isset( $product_details_data['data']['packingNameEnSet'] ) && $product_details_data['data']['packingNameEnSet'] != '' && !empty( $product_details_data['data']['packingNameEnSet'] ) ){
            $attribute_position = $attribute_position + 1;
                            //  &_method=DELETE&attribute_names%5B          2                %5D=Packing
            $data_attribute .= '&_method=DELETE&attribute_names%5B' . $attribute_position . '%5D=Packing';
            //                  &attribute_position%5B            2              %5D=           2               &attribute_visibilities%5B          2                %5D=0&attribute_visibilities%5B          2                %5D=1&attribute_variations%5B           2               %5D=0
            $data_attribute .= '&attribute_position%5B' . $attribute_position . '%5D=' . $attribute_position . '&attribute_visibilities%5B' . $attribute_position . '%5D=0&attribute_visibilities%5B' . $attribute_position . '%5D=1&attribute_variations%5B' . $attribute_position . '%5D=0';
//                              &attribute_variations%5B2%5D=1&attribute_values%5B        2                  %5D=Plastic%20bags
            $data_attribute .= '&attribute_variations%5B2%5D=0&attribute_values%5B' . $attribute_position . '%5D=';
            //                  &attribute_values%5B' . $attribute_position . '%5D=
            foreach ( $product_details_data['data']['packingNameEnSet'] as $key => $packing ){
                $data_attribute .= str_replace('+', '%20', urlencode( $packing ) );
                if ($key !== array_key_last( $product_details_data['data']['packingNameEnSet'] ) ) {
                    $data_attribute .= '%7C';
                }
            }
        }

        return $data_attribute;
    }

    /**
     * Makes total update of product
     * @param $created_product
     * @return mixed
     * @throws GuzzleException
     * @throws RequestException
     */
    public function CJProductsUpdate($created_product)
    {
        $date_time = now()->format('Y-m-d H:i:s');

        $current_updating = $date_time;

        $external_data = json_decode($created_product->external_data, true);

        $access_token_data = $this->getAccessToken();

        // log if error from API
        if ( !isset( $access_token_data['data']['accessToken'] ) ){
            \Log::channel('cj-api-error')->error( "Error in getting access token. Result of request: \n code: " . $access_token_data['code'] . " message: " . $access_token_data['message'] . " name: " . $created_product->name );
        }

        // get product details by API
        sleep(2);
        $product_details_data = $this->getRequestAPI(self::PARAMS_GET_PRODUCT_DETAILS . '?pid=' . $external_data['product_cj_id'], [
            'headers' => [
                'CJ-Access-Token'   =>  $access_token_data['data']['accessToken'],
                'Content-Type'      =>   'application/json',
            ],
        ]);

        // log if error from API
        if ( !isset($product_details_data['data']['productKeyEn']) || $product_details_data['data']['productKeyEn'] == '' || $product_details_data['data']['productKeyEn'] == null ){
            \Log::channel('cj-api-error')->error( "Error in getting productDetails API request. Result of request: \n code: " . $product_details_data['code'] . " message: " . $product_details_data['message'] . " name: " . $created_product->name );
            return 'api_error';
        }

        // get all variants by API
        sleep(2);
        $product_variants_data = $this->getRequestAPI(self::PARAMS_GET_VARIANTS_PRODUCT . '?pid=' . $external_data['product_cj_id'], [
            'headers' => [
                'CJ-Access-Token'   =>  $access_token_data['data']['accessToken'],
                'Content-Type'      =>   'application/json',
            ],
        ]);

        // log if error from API
        if ( !isset($product_variants_data['data']) || $product_variants_data['data'] == null || $product_variants_data['data']== '' ){
            \Log::channel('cj-api-error')->error( "Error in getting product variations API request. Result of request: \n code: " . $product_variants_data['code'] . " message: " . $product_variants_data['message'] . " name: " . $created_product->name );
            return 'api_error';
        }

        // create string of data
        $data_attribute = $this->createDataAttributesString($product_variants_data, $product_details_data);

        // attributes saving
        $attribute_response = HelperAPIService::saveProductsProperties($data_attribute, 'add_new_attribute', $created_product->id);

        // save variations with one image on each variant
        $variants_additional_info = [];
        $first_iteration = true;
        $data_of_update_variations = '';
        foreach ( $product_variants_data['data'] as $product_variant ) {

            sleep(1.5);
            $product_variant_stock_data = $this->getRequestAPI(self::PARAMS_GET_VARIANT_STOCK . '?vid=' . $product_variant['vid'], [
                'headers' => [
                    'CJ-Access-Token'   =>  $access_token_data['data']['accessToken'],
                    'Content-Type'      =>   'application/json',
                ],
            ]);

            if ( !isset( $product_details_data['data']['productKeyEn'] ) ){
                return 'api_error';
            }

            // get data_string with variants
            $data_for_create_variation_string = [
                'key_attribute'         =>  $product_details_data['data']['productKeyEn'],
                'material'              =>  $product_details_data['data']['materialNameEnSet'][0],
                'packing'               =>  $product_details_data['data']['packingNameEnSet'][0],
                'value_attribute'       =>  $product_variant['variantKey'],
                'variant_img'           =>  $product_variant['variantImage'],
                'variant_sku'           =>  $product_variant['variantSku'],
                'variant_price'         =>  $product_variant['variantSellPrice'],
                'variant_storage_count' =>  $product_variant_stock_data['data'][0]['storageNum'],
                'variant_weight'        =>  $product_variant['variantWeight'],
                'variant_length'        =>  $product_variant['variantLength'],
                'variant_width'         =>  $product_variant['variantWidth'],
                'variant_height'        =>  $product_variant['variantHeight'],
            ];

            if (isset($data_of_update_variations['string'])){
                $data_string = $data_of_update_variations['string'];
                $iteration_index = $data_of_update_variations['iteration_index'];
            } else {
                $data_string = '';
                $iteration_index = 0;
            }

            $data_of_update_variations = HelperAPIService::createDataStringForSaveVariables( $data_for_create_variation_string, $first_iteration, $data_string, $iteration_index, $created_product );
            $first_iteration = false;

            // save additional info to each variant json column
            $current_variant_id = $data_of_update_variations['variation_id'];

            $current_variant_additional_info = [
                'source'                        => 'cj',
                'data'              => $product_variant,
                'storages_stocks'   => $product_variant_stock_data['data'],
                'updated_loop'      => $current_updating,
                'updated_at'        => now()->format('Y-m-d H:i:s'),
            ];

            $json_external_current_variant_data = json_encode( $current_variant_additional_info );
            // update json external additional data of current variation
            Product::where( 'id', $current_variant_id )->update( [
                'external_data' => $json_external_current_variant_data,
            ] );

            // save all additional information into json column of parent product
            $variants_additional_info[] = [
                'data'              => $product_variant,
                'storages_stocks'   => $product_variant_stock_data['data']
            ];

        }

        // save all variations with 1 image on each variant
        if ( isset( $data_of_update_variations['string'] ) ) {
            $variants_response = HelperAPIService::saveProductsProperties($data_of_update_variations['string'], 'save_product_variation', $created_product->id );
        }

        // main product updating
        if ( $data_of_update_variations['is_publish'] === true) {
            $product_status = 'Published';
        } else {
            $product_status = 'Draft';
        }

        // collect data for createDataStringForFinalUpdate()
        $data_for_create_final_string = [
            'product_title'         =>  $product_details_data['data']['productNameEn'],
            'product_sku'           =>  $product_details_data['data']['productSku'],
            'product_weight'        =>  $product_details_data['data']['packingWeight'],
            'image_array'           =>  $product_details_data['data']['productImageSet'],
            'video_url'             =>  $product_details_data['data']['productVideo'],
//            'video_url'             =>  'https://video.cjdropshipping.com/1da50720c46c71ed809f0675b3ed0102/8d8049fb35c84ca78959132c4e147292-f6d7994995c817f1d7ecd8c9084fd4ed-ld.mp4',
            'product_description'   =>  $product_details_data['data']['description'],
            'product_status'        =>  $product_status,
        ];

        $data_final_update = HelperAPIService::createDataStringForFinalUpdate( $data_for_create_final_string );

        // save product with all variations and images
        $final_response = HelperAPIService::saveProductsProperties( $data_final_update, 'update_basic_info_web', $created_product->id );

        $description_with_html_tags = $product_details_data['data']['description'];

        $additional_info = [
            'source'                        => 'cj',
            'data_after_create_product_api' => [
                'price'         =>  $external_data['price'],
                'product_type'  =>  $external_data['product_type'],
                'remark'        =>  $external_data['remark'],
                'source'        =>  $external_data['source'],
                'created'       =>  $external_data['created'],
                'is_video'      =>  $external_data['is_video'],
                'listed_num'    =>  $external_data['listed_num'],
                'category_id'   =>  $external_data['category_id'],
                'mark_status'   =>  $external_data['mark_status'],
                'product_sku'   =>  $external_data['product_sku'],
                'sale_status'   =>  $external_data['sale_status'],
                'source_from'   =>  $external_data['source_from'],
                'supplier_id'   =>  $external_data['supplier_id'],
                'product_name'  =>  $external_data['product_name'],
                'product_unit'  =>  $external_data['product_unit'],
                'category_name' =>  $external_data['category_name'],
                'listing_count' =>  $external_data['listing_count'],
                'product_cj_id' =>  $external_data['product_cj_id'],
                'product_image' =>  $external_data['product_image'],
                'supplier_name' =>  $external_data['supplier_name'],
                'product_clear_weight'=>  $external_data['product_weight'],
                'product_packing_weight'=>  $external_data['product_weight'],
            ],

            'product_details_data' => $product_details_data['data'],

            'variants_update_additional_data' => $variants_additional_info,

            'updated_loop'  =>  $current_updating,
            'updated_at'   => now()->format('Y-m-d H:i:s'),
        ];

        $json_external_product_data = json_encode( $additional_info );

        // update json external additional data
        Product::where( 'id', $created_product->id )->update( [
            'description'   => $description_with_html_tags,
            'external_data' => $json_external_product_data
        ] );

        return 'success';
    }


    // temporary method for save product
    public function testSavingProducts()
    {
        $categories = Category::where('external_data->source', 'cj')->get();


//        $this->sendTelegramNotification(" 🤖 Notice 🤖 \n changes in: CJ API \n add dispatch for products adding queue process start 🚀");

        foreach ($categories as $category) {
//            (new \App\Services\CjDropshippingService)->testSavingProducts($category);
//            $cj_service->testSavingProducts($category);
            $result = $this->createEmptyProductFromApi( $category );
            dd($result);
//            ProcessProductsFromCategoryJob::dispatch( $category )
//                ->onConnection('database')
//                ->onQueue('cj_create_product_queue');
        }


        switch ( $result['result'] ) {
            case 'no_products':
                $this->fail();
                $job_id = $this->jobId();
                \Log::channel('cj-api-error')->error( "Error: request to productList API return empty array \n category_id: " . $result['category_ex_id'] . " category_name: " . $result['category_name'] . "job_id: " . $job_id . " timestamp: " . $result['datetime'] );
                break;
            case 'success':
                \Log::channel('cj-api-info')->info("Product : " . $result['product_name'] . " created successfully  | timestamp: " . $result['datetime'] );
                break;
        }

        dd('stop');
        $category->external_id = '87CF251F-8D11-4DE0-A154-9694D9858EB3';
//        $products_array = $this->getProductsFromCategory($category->external_id, $category->name);
        $products_array = $this->getProductsFromCategory('7CB75550-C920-47A8-8A65-27C34ED1C05E', $category->name);
        dd($products_array);

        // If products array is empty, repeat try after pause in 2 seconds, because sometimes API needs pause between requests
        if (empty($products_array)) {

            sleep(1.2);
            $products_array = $this->getProductsFromCategory($category->external_id, $category->name);
        }

        // If products array is empty second time, mark task as failed
        if (empty($products_array)) {

            $date_time = now()->format('Y-m-d H:i:s');
            \Log::channel('cj-api-error')->error( "Error: request to productList API return empty array \n category_id: " . $category->external_id . " category_name: " . $category->name . " timestamp: " . $date_time);
//            $this->fail();
//            $this->release(2);Error in second productList API request

        } else {

            // save each product from current category as first creating to Draft
            foreach ($products_array as $product) {
                // Get existing product with matching product_cj_id
                $existing_product = Product::where('external_data->product_cj_id', $product['pid'])->first();
                // If product exists, skip creation
                if ($existing_product) {
                    continue;
                }



            }
        }



        // category: C62BC6BF-BA2B-41ED-AB12-599A6D7FCAA5

//        $products_array = $this->getProductsFromCategory($category->external_id, $category->name);
////        dd($products_array);
//        // If products array is empty, repeat try after pause in 2 seconds, because sometimes API needs pause between requests
//        if (empty($products_array)) {
//
//            sleep(1.2);
//            $products_array = $this->getProductsFromCategory($category->external_id, $category->name);
//        } else {
//
//            switch ($products_array[0]) {
//                case 'api_error':
//                case 'no_products':
//                    \Log::channel('cj-api-error')->error( "Error in first productList API request. api_error");
//                    $this->release(2);
//                    break;
//                case 'go_to_failed':
//                    \Log::channel('cj-api-error')->error( "Error in first productList API request. Mark as failed");
//                    break;
//            }
////            $this->delete();
//        }
//
//        // If products array is empty second time, mark task as failed
//        if (empty($products_array)) {
//
//            $date_time = now()->format('Y-m-d H:i:s');
//            \Log::channel('cj-api-error')->error( "Error: request to productList API return empty array \n category_id: " . $category->external_id . " category_name: " . $category->name . " timestamp: " . $date_time);
////            $this->fail();
//            $this->release(2);
//
//        } else {
//
//            // save each product from current category as first creating to Draft
//            foreach ($products_array as $product) {
//                // Get existing product with matching product_cj_id
//                $existing_product = Product::where('external_data->product_cj_id', $product['pid'])->first();
//                // If product exists, skip creation
//                if ($existing_product) {
//                    continue;
//                }
//                $this->createProduct($product, $category->id);
//            }
//        }



//        $category_id = $category->id;
//        $category_cj_id = $category->external_id;
//
//        $products_array = $this->getProductsFromCategory($category->external_id, $category->name);
//         dd($products_array);
//
//        // If products array is empty, repeat try after pause in 2 seconds, because sometimes API needs pause between requests
//        if (empty($products_array)) {
//
//            sleep(1.2);
//            $products_array = $this->getProductsFromCategory($category->external_id, $category->name);
//        }
//
//        // If products array is empty second time, mark task as failed
//        if (empty($products_array)) {
//
//            $date_time = now()->format('Y-m-d H:i:s');
//            \Log::channel('cj-api-error')->error( "Error: request to productList API return empty array \n category_id: " . $this->category->external_id . " category_name: " . $this->category->name . " timestamp: " . $date_time);
////            $this->fail();
////            $this->release(2);
//
//        } else {
//
//            // save each product from current category as first creating to Draft
//            foreach ($products_array as $product) {
//                // Get existing product with matching product_cj_id
//                $existing_product = Product::where('external_data->product_cj_id', $product['pid'])->first();
//                // dd($existing_product);
//                // If product exists, skip creation
//                if ($existing_product) {
//                    continue;
//                }
//                dd($product, $category->id);
//                $this->createProduct($product, $category->id);
//            }
//        }
//        dd('stop');

    }


    /**
     * Create new order on CJ by API
     * use logistic API first
     *
     * @param $params (array) with necessary data:
     * $params['order_number'] -- string
     * $params['shipping_zip'] -- string ( 5 digits for delivery district: '74100' as example )
     * $params['country_code'] -- string ( ISO code with 2 chars: search it on https://www.iso.org/obp/ui/#search for each country -- SG for Singapore as example )
     * $params['country_name'] -- string ( full name for delivery country: 'Ukraine' for Ukraine as example )
     * $params['shipping_province'] -- string ( name of province, state or region for delivery )
     * $params['shipping_city'] -- string ( name of city for delivery )
     * $params['shipping_address'] -- string ( address for delivery, for example: 'Main Street, 123, Apt 456'-- that means street Main, house 123 and flat 456 )
     * $params['shipping_customer_name'] -- string ( customer name for delivery, for example: 'John Doe' )
     * $params['shipping_phone'] -- string ( customer phone for delivery, for example: '1234567890' )
     * $params['note'] -- string ( optionally, max 500 chars, customer note for delivery, for example: 'be careful with packing, please' )
     * $params[''] -- string (  )
     * @return mixed
     * @throws RequestException
     */
    public static function createOrder( $params )
    {
        $product = Product::where('id', 1386)->first();
        // TODO: create switch/case for getting CJ or other source country from
        $data = json_decode($product->external_data, true);
        // use first storage country -- CN as default


        switch ( $data['source'] ) {
            case 'cj':
                $country_code = $data['storages_stocks'][0]['countryCode'];
                break;
            case 'bg':
                // search as in BG json
                break;
        }
        // if $data['source'] == 'cj' than search CN as in CJ

        dd($country_code, $params);


        $to = self::URL . self::ORDER . 'createOrder';

        $response = (new CjDropshippingService)->requestAPI( $to, [
            'orderNumber'           =>  $params['order_number'],
            'shippingZip'           =>  $params['shipping_zip'],
            'shippingCountryCode'   =>  $params['country_code'],
            'shippingCountry'       =>  $params['country_name'],
            'shippingProvince'      =>  $params['shipping_province'],
            'shippingCity'          =>  $params['shipping_city'],
            'shippingAddress'       =>  $params['shipping_address'],
            'shippingCustomerName'  =>  $params['shipping_customer_name'],
            'shippingPhone'         =>  $params['shipping_phone'],
            'remark'                =>  isset($params['note']) ? $params['note'] : '',
            'fromCountryCode'       =>  $country_code,
            'logisticName'          =>  '',
            'houseNumber'           =>  '',
            'products'              =>  [
                'vid'               =>  '',
                'quantity'          =>  '',
                'shippingName'      =>  '',
            ],
        ]);

        if ($response['result'] === false && $response['success'] === false){
            self::sendTelegramNotification("⚠ Warning ⚠ \n error in: CJ API \n can not get token \n code:   ".$response['code']."\n "."cause:   ".$response['message']."\n request_ID:   ".$response['requestId']);
        }

        return $response;

    }



}
