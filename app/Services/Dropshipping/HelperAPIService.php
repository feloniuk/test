<?php

namespace App\Services\Dropshipping;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductMeta;
use App\Services\Actions\Facades\VendorProductActionFacade as VendorProductAction;
use App\Traits\ModelTraits\hasFiles;
use App\Traits\TelegramNotificationTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class HelperAPIService {

    use HasFiles;
    use TelegramNotificationTrait;

    /**
     * Create slug and permalinks for product
     * @param $product
     * @return mixed
     */

    public static function createProductSlug($product)
    {
        $request = new Request();
        $request->setMethod('POST');
        $request->headers->set('Content-Type', 'application/json');

        $request->request->add([
            'permalink' => $product->name,
            'code' => $product->code,
        ]);

        $request->merge([
            'permalink' => $product->name,
            'code' => $product->code,
        ]);

        $response = VendorProductAction::execute('updatePermalink', $request);

        $response = VendorProductAction::execute('update_basic_info', $request);
    }


    /**
     *  Create Empty Product from API as first loop to Draft
     * @param $product
     * @param $category_id
     * @param $external_product_data
     * @return mixed
     */
    public static function createProduct ( $product, $category_id, $external_product_data ){

        $json_external_product_data = json_encode($external_product_data);

        $cleared_from_brands_name = removerBrandNames( $product['productNameEn'] );

        // saving product
        $created_product = Product::create([
            'name' => $cleared_from_brands_name ?? 'Untitled product',
            'action' => 'update_basic_info',
            'status' => 'Draft', // if there is no image make it "Draft" or "Published"
            'vendor_id' => 1,
//          'type' => 'Simple',  // as default
        ]);

        // create category-product relation
        (new ProductCategory)->store([
            'product_id' => $created_product->id,
            'category_id' => $category_id,
        ]);

        // create permalink and slug
        HelperAPIService::createProductSlug($created_product);

        // update json external additional data
        Product::where( 'id', $created_product->id )->update( ['external_data' => $json_external_product_data] );

        return 'success';
    }


    /**
     * Create data string for include uploaded images to product
     * @param $urls_array
     * @param bool $is_multiple_image_upload
     * @return mixed
     */

    public function uploadImagesAndCreateDataString( $urls_array, $is_multiple_image_upload, $video_url = '', $iteration_index = null )
    {
        // saving-product-media=1
        //&meta_image%5B%5D=20230518%2F4870c6466d133a3bbfc824ebf32cee8f.webp
        //&meta_image%5B%5D=20230518%2F3697e8959dff632f281fce8488f9cf2c.webp
        //&meta_image%5B%5D=20230518%2Fe9a801b5786c6bdd0cbac0d4f91b9199.webp
        //&meta_image%5B%5D=20230518%2F62d4d06181f07d97aa4b2add3cc227fa.webp
        //&meta_image%5B%5D=20230518%2F892b3140410bdb31a8d6e521c391f9f8.webp
        // &video_input=link&filename=https%3A%2F%2Fvideo.cjdropshipping.com%2F1da50720c46c71ed809f0675b3ed0102%2F8d8049fb35c84ca78959132c4e147292-f6d7994995c817f1d7ecd8c9084fd4ed-ld.mp4
        //&file=

        $data_string = '';
        $img_str = '';
        $first_iteration = true;
        foreach ( $urls_array as $image_url ) {

            $file_ids = null;

            if ( isset($image_url) && $image_url !='' ){

                $files = (new \App\Models\File)->storeFromExternalUrl($image_url, $this->uploadPath(), ['isUploaded' => false, 'isOriginalNameRequired' => true, 'isMediaManager' => true, 'showForAdmin' => false, 'thumbnail' => true]);

                foreach ($files as $file){
                    $file_ids[] = $file['id'];
//                    $file_id = $file['id'];
//                    $full_file = $file['file'];
                    if ($is_multiple_image_upload){
                        $img_str .='&meta_image%5B%5D=' . str_replace('public/uploads/', '', $this->uploadPath() ) . '%2F' .$file['file'];
                    } else {
                        $img_str .= '&meta_image%5B' . $iteration_index . '%5D=' . str_replace('public/uploads/', '', $this->uploadPath() ) . '%2F' .$file['file'];
                    }

                }

            } else {
                $img_str = '';
            }

            // resize thumbnails
            if (isset($file_ids) && $file_ids != null ){
                $this->createThumbnail($file_ids);
            }

            if ($is_multiple_image_upload) {
                if ($first_iteration){
                    $data_string .= '&saving-product-media=1';
                    $first_iteration = false;
                }
            }


        }
        $data_string .= $img_str;

        if ($is_multiple_image_upload) {

            if ( $video_url != '' && is_string($video_url) ) {
                $data_string .= '&video_input=link&filename=' . rawurlencode( $video_url );
            }

            $data_string .= '&file=';
        }

        return $data_string;
    }


    /**
     * Make data string for product update
     * @param $data_for_create_final_string
     * as params necessary associative array with next keys:
     * 'product_title' (string)
     * 'product_sku' (string)
     * 'product_weight' (string ot int)
     * 'image_array' (simple array)
     * 'video_url' (string)
     * 'product_description' (string with html-tags)
     * 'product_status' (string)
     * @return mixed
     */

    public static function createDataStringForFinalUpdate( $data_for_create_final_string )
    {

        $updating_data = '';
        // description update in the end
        // product in CJ each is variable, so there is no price for main product
        //                 description=&summary=&meta_virtual=0&meta_downloadable=0&type=Variable%20Product&meta_external_product%5Burl%5D=&meta_external_product%5Btext%5D=&regular_price=
        $updating_data .= 'description=&summary=&meta_virtual=0&meta_downloadable=0&type=Variable%20Product&meta_external_product%5Burl%5D=&meta_external_product%5Btext%5D=&regular_price=';
        // enable if has sale action
        //                 &sale_price=&sale-dates=1&sale_from=&sale_to=
        $updating_data .= '&sale_price=&sale-dates=1&sale_from=&sale_to=';
        // enable if necessary to make product downloadable
        //                 &has_downloadables=1&meta_downloadable_files%5B0%5D%5Bname%5D=&meta_downloadable_files%5B0%5D%5Burl%5D=&meta_download_limit=&meta_download_expiry=
        $updating_data .= '&has_downloadables=1&meta_downloadable_files%5B0%5D%5Bname%5D=&meta_downloadable_files%5B0%5D%5Burl%5D=&meta_download_limit=&meta_download_expiry=';
        // tax class and SKU
        //                 &meta_tax_classes=&sku=       eachVariationSku
        $updating_data .= '&meta_tax_classes=&sku=' . $data_for_create_final_string['product_sku'];
        // disable manage stock in default simply product, because in CJ only variable products
        //                 &manage_stocks=0&total_stocks=&meta_backorder=0&meta_stock_threshold=&meta_hide_stock=0
        $updating_data .= '&manage_stocks=0&total_stocks=&meta_backorder=0&meta_stock_threshold=&meta_hide_stock=0';
        // in stock every time, but if at least 1 variation has stock < 10, make product as Draft
        //                 &meta_stock_status=In%20Stock
        $updating_data .= '&meta_stock_status=In%20Stock';
        // disable 1 product to one hands, disable cash on delivery
        //                 &meta_individual_sale=0&meta_shipping_id=Select%20One&meta_cash_on_delivery=0
        $updating_data .= '&meta_individual_sale=0&meta_shipping_id=Select%20One&meta_cash_on_delivery=0';
        // show weight with packing
        //                 &meta_weight=        100
        $updating_data .= '&meta_weight=' . $data_for_create_final_string['product_weight'];
        // no data of dimension of main product
        //                 &meta_dimension%5Blength%5D=&meta_dimension%5Bwidth%5D=&meta_dimension%5Bheight%5D=
        $updating_data .= '&meta_dimension%5Blength%5D=&meta_dimension%5Bwidth%5D=&meta_dimension%5Bheight%5D=';
        // no warranty yet
        //                 &meta_warranty_type=No%20Warranty&meta_warranty_period=&meta_warranty_policy=
        $updating_data .= '&meta_warranty_type=No%20Warranty&meta_warranty_period=&meta_warranty_policy=';
        // estimated delivery will create to each country by another API
        //                 &meta_enable_b2b=0&meta_b2b_data%5B0%5D%5Bmin_qty%5D=&meta_b2b_data%5B0%5D%5Bmax_qty%5D=&meta_b2b_data%5B0%5D%5Bprice%5D=
        $updating_data .= '&meta_enable_b2b=0&meta_b2b_data%5B0%5D%5Bmin_qty%5D=&meta_b2b_data%5B0%5D%5Bmax_qty%5D=&meta_b2b_data%5B0%5D%5Bprice%5D=';
        //                 &meta_purchase_note=&meta_estimated_delivery=
        $updating_data .= '&meta_purchase_note=&meta_estimated_delivery=';
        // reviews disable yet
        //                 &meta_enable_reviews=0&meta_enable_reviews=1
        $updating_data .= '&meta_enable_reviews=0&meta_enable_reviews=1';
        // add images and video string
        // &saving-product-media=1&video_input=file&file=https://video.cjdropshipping.com/1da50720c46c71ed809f0675b3ed0102/8d8049fb35c84ca78959132c4e147292-f6d7994995c817f1d7ecd8c9084fd4ed-ld.mp4
        $media_string = (new HelperAPIService)->uploadImagesAndCreateDataString( $data_for_create_final_string['image_array'], true, $data_for_create_final_string['video_url'] );
        $updating_data .= $media_string;
        // seo meta title
        $title_cleared = replacerBrandNames( $data_for_create_final_string['product_title'] );
        //                 &meta_seo%5Btitle%5D=Meta%20Title
        $updating_data .= '&meta_seo%5Btitle%5D=Buy%20' . rawurlencode( $title_cleared ) . '%20at%20a%20Affordable%20Price%20%7C%20Cool%20Orca%20Global%20Store';
        // seo meta description
        $cleared_description_for_meta_description = strip_tags( $data_for_create_final_string['product_description'] );
        //                 &meta_seo%5Bdescription%5D=Meta%20Description
        $updating_data .= '&meta_seo%5Bdescription%5D=' . rawurlencode( $cleared_description_for_meta_description );
        // product status
        //                 &status=         Published
        $updating_data .= '&status=' . $data_for_create_final_string['product_status'];
        // features will be change manually
        //                 &available-dates=1&available_from=&available_to=&isFeatured=0&brand_id=&has-tags=1
        $updating_data .= '&available-dates=1&available_from=&available_to=&isFeatured=0&brand_id=&has-tags=1';
        // end of old version 1.1
//        $updating_data .= '&available-dates=1&available_from=&available_to=&isFeatured=0&_method=DELETE&brand_id=&has-tags=1';

        return $updating_data;
    }

    /**
     * make type to DB
     * @param $data
     * @param $action
     * @param $id
     * @return mixed
     */

    public static function saveProductsProperties( $data, $action, $id )
    {
        $request = new Request();
        $request->setMethod('POST');
        $request->headers->set('Content-Type', 'application/json');

        $request->request->add([
            'id' => $id,
            'data' => $data,
            'action' => $action,
        ]);

        $request->merge([
            'id' => $id,
            'data' => $data,
            'action' => $action,
        ]);

        $response = VendorProductAction::execute($action, $request);

        return $response;
    }


    /**
     * Make data string for create variations with image on each item
     * Can be used inside loop iteration of product variants array
     * @param $data_for_create_variation_string
     * @param $first_iteration
     * @param $iteration_index
     * @param $data_save_product_variation
     * @param $created_product
     * @return mixed
     */

    public static function createDataStringForSaveVariables( $data_for_create_variation_string, $first_iteration, $data_save_product_variation, $iteration_index, $created_product )
    {
        if (!isset($data_save_product_variation)){
            $data_save_product_variation = '';
            $iteration_index = 0;
        }

        if ( $first_iteration ){
            $iteration_index = 0;

            //                               default_attributes%5B       color                                                                                                %5D=
            $data_save_product_variation .= 'default_attributes%5B' . strtolower(str_replace(' ', '', $data_for_create_variation_string['key_attribute'] ) ) . '%5D=';
            //                               &default_attributes%5Bmaterial%5D=&default_attributes%5Bpacking%5D=
//            $data_save_product_variation .= '&default_attributes%5Bmaterial%5D=&default_attributes%5Bpacking%5D=';
        }

        // get index for create next variation
        $records = Product::where( 'parent_id', $created_product->id )->get();
        $index = $records->count() > 0 ? $records->count() : 0;

        $request = new Request();
        $request->setMethod('POST');
        $request->headers->set('Content-Type', 'application/json');

        // create next variation
        $request->merge([
            'id' => $created_product->id,
            'type' => '0',
            'action' => 'add_product_variation',
            'index' => $index,
        ]);
        $response = VendorProductAction::execute('add_product_variation', $request);

        $variation_id = Product::where( 'parent_id', $created_product->id )->max('id');
        //                               &variable_post_id%5B           0            %5D=       1365
        $data_save_product_variation .= '&variable_post_id%5B' . $iteration_index . '%5D=' . $variation_id;
        //                               &attribute_                    color                                                                                   %5B     0                  %5D=                         Black
        $data_save_product_variation .= '&attribute_' . strtolower(str_replace(' ', '', $data_for_create_variation_string['key_attribute'] ) ) . '%5B' . $iteration_index . '%5D=' . rawurlencode( $data_for_create_variation_string['value_attribute'] );
        //   &attribute_material%5B0%5D=                                                      Plastic
        $data_save_product_variation .= '&attribute_material%5B' . $iteration_index . '%5D=' . str_replace('+', '%20', urlencode( $data_for_create_variation_string['material'] ) );
        //   &attribute_packing%5B0%5D=                                       Plastic%20bags
        $data_save_product_variation .= '&attribute_packing%5B' . $iteration_index . '%5D=' . str_replace('+', '%20', urlencode( $data_for_create_variation_string['packing'] ) );
        // create single image data string
        $image_variant_str = (new HelperAPIService)->uploadImagesAndCreateDataString( [ $data_for_create_variation_string['variant_img'] ], false, '', $iteration_index);
        //                               &_method=DELETE&meta_image%5B0%5D=20230615%2F6e18871f3eb076cd349cb8559f355eb4.webp
        $data_save_product_variation .= '&_method=DELETE' . $image_variant_str;
        //                               &variable_sku%5B       0                %5D=       skuksjdkvjbxc
        $data_save_product_variation .= '&variable_sku%5B' . $iteration_index . '%5D=' . $data_for_create_variation_string['variant_sku'];

        $make_product_publish = true;
        if ( $data_for_create_variation_string['variant_storage_count'] <= 10 ){
            $make_product_publish = false;
            $variable_status = 'Draft';
        }
        //                               &variable_status%5B        0               %5D=Draft&variable_status%5B        0               %5D=Published
        $data_save_product_variation .= '&variable_status%5B' . $iteration_index . '%5D=Draft&variable_status%5B' . $iteration_index . '%5D=Published';
        //                               &meta_downloadable%5B          0             %5D=0&meta_virtual%5B         0             %5D=0&variable_manage_stocks%5B           0            %5D=0&variable_manage_stocks%5B        0               %5D=1     &meta_enable_b2b%5B       0                %5D=0     &variable_regular_price%5B       0                %5D=       10
        $data_save_product_variation .= '&meta_downloadable%5B' . $iteration_index . '%5D=0&meta_virtual%5B' . $iteration_index .'%5D=0&variable_manage_stocks%5B' . $iteration_index . '%5D=0&variable_manage_stocks%5B' . $iteration_index . '%5D=1' . '&meta_enable_b2b%5B' . $iteration_index . '%5D=0' . '&variable_regular_price%5B' . $iteration_index . '%5D=' . $data_for_create_variation_string['variant_price'];
        //                               &variable_sale_price%5B        0               %5D=&variable_sale_from%5B          0             %5D=&variable_sale_to%5B          0             %5D=&variable_total_stocks%5B         0              %5D=     101
        $data_save_product_variation .= '&variable_sale_price%5B' . $iteration_index . '%5D=&variable_sale_from%5B' . $iteration_index . '%5D=&variable_sale_to%5B' . $iteration_index . '%5D=&variable_total_stocks%5B' . $iteration_index . '%5D=' . $data_for_create_variation_string['variant_storage_count'];
        // send email if stock < 10
        //                               &meta_backorder%5B         0              %5D=0&meta_stock_threshold%5B            0           %5D=10
        $data_save_product_variation .= '&meta_backorder%5B' . $iteration_index . '%5D=0&meta_stock_threshold%5B' . $iteration_index . '%5D=10';
        //                               &meta_b2b_data%5B          0             %5D%5B0%5D%5Bmin_qty%5D=&meta_b2b_data%5B         0              %5D%5B0%5D%5Bmax_qty%5D=&meta_b2b_data%5B        0               %5D%5B0%5D%5Bprice%5D=
        $data_save_product_variation .= '&meta_b2b_data%5B' . $iteration_index . '%5D%5B0%5D%5Bmin_qty%5D=&meta_b2b_data%5B' . $iteration_index . '%5D%5B0%5D%5Bmax_qty%5D=&meta_b2b_data%5B' . $iteration_index . '%5D%5B0%5D%5Bprice%5D=';
        //                               &meta_weight%5B0%5D=      100
        $data_save_product_variation .= '&meta_weight%5B' . $iteration_index . '%5D=' . $data_for_create_variation_string['variant_weight'];
        //                               &meta_dimension%5B         0              %5D%5Blength%5D=         143
        $data_save_product_variation .= '&meta_dimension%5B' . $iteration_index . '%5D%5Blength%5D=' . $data_for_create_variation_string['variant_length'];
        //                               &meta_dimension%5B         0              %5D%5Bwidth%5D=          100
        $data_save_product_variation .= '&meta_dimension%5B' . $iteration_index . '%5D%5Bwidth%5D=' . $data_for_create_variation_string['variant_width'];
        //                               &meta_dimension%5B         0              %5D%5Bheight%5D=             43
        $data_save_product_variation .= '&meta_dimension%5B' . $iteration_index . '%5D%5Bheight%5D=' . $data_for_create_variation_string['variant_height'];
        //                               &meta_shipping_id%5B           0            %5D=no-class&meta_tax_classes%5B       0                %5D=standard&variable_description%5B       0                %5D=&meta_downloadable%5B          0             %5D%5B0%5D%5Bname%5D=&meta_downloadable_files%5B          0             %5D%5B0%5D%5Burl%5D=&meta_download_limit%5B       0                %5D=&meta_download_expiry%5B           0            %5D=           &variable_post_id%5B1%5D=1366&attribute_color%5B1%5D=Blue&_method=DELETE&_token=xZYYYlAIrGm3wlDjVIzzw8hezkXQe6mHSGifJRxV&meta_image%5B1%5D=20230615%2F98c438a8a7610ddc4454b3103c6c0537.webp&variable_sku%5B1%5D=&variable_status%5B1%5D=Draft&variable_status%5B1%5D=Published&meta_downloadable%5B1%5D=0&meta_virtual%5B1%5D=0&variable_manage_stocks%5B1%5D=0&variable_manage_stocks%5B1%5D=1&meta_enable_b2b%5B1%5D=0&variable_regular_price%5B1%5D=10&variable_sale_price%5B1%5D=&variable_sale_from%5B1%5D=&variable_sale_to%5B1%5D=&variable_total_stocks%5B1%5D=102&meta_backorder%5B1%5D=0&meta_stock_threshold%5B1%5D=&meta_b2b_data%5B1%5D%5B0%5D%5Bmin_qty%5D=&meta_b2b_data%5B1%5D%5B0%5D%5Bmax_qty%5D=&meta_b2b_data%5B1%5D%5B0%5D%5Bprice%5D=&meta_weight%5B1%5D=100&meta_dimension%5B1%5D%5Blength%5D=143&meta_dimension%5B1%5D%5Bwidth%5D=100&meta_dimension%5B1%5D%5Bheight%5D=43&meta_shipping_id%5B1%5D=no-class&meta_tax_classes%5B1%5D=standard&variable_description%5B1%5D=&meta_downloadable%5B1%5D%5B0%5D%5Bname%5D=&meta_downloadable_files%5B1%5D%5B0%5D%5Burl%5D=&meta_download_limit%5B1%5D=&meta_download_expiry%5B1%5D=
        $data_save_product_variation .= '&meta_shipping_id%5B' . $iteration_index . '%5D=no-class&meta_tax_classes%5B' . $iteration_index . '%5D=standard&variable_description%5B' . $iteration_index . '%5D=&meta_downloadable%5B' . $iteration_index . '%5D%5B0%5D%5Bname%5D=&meta_downloadable_files%5B' . $iteration_index . '%5D%5B0%5D%5Burl%5D=&meta_download_limit%5B' . $iteration_index . '%5D=&meta_download_expiry%5B' . $iteration_index . '%5D=';

//        $data_save_product_variation .= '&_method=DELETE&meta_image%5B0%5D=20230518%2F6912ffafcfbee56d0cad24239026c6bf.webp';

        $iteration_index = $iteration_index + 1;

        return [
            'string'            => $data_save_product_variation,
            'is_publish'        => $make_product_publish,
            'iteration_index'   => $iteration_index,
            'variation_id'      =>  $variation_id,
        ];
    }

    /**
     * Delete products if necessary force
     * Can be used inside loop iteration of product variants array
     * @param $product_id
     * @return mixed
     */


    public static function forceDeleteProduct($product_id)
    {
        $product = Product::withTrashed()->where('id', $product_id)->first();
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
//        Session::flash('success', __('Product deleted permanently.'));
//        return redirect()->route('product.index');
    }


}
