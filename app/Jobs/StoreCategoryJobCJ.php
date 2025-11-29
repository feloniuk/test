<?php

namespace App\Jobs;

use App\Models\Category;
use App\Services\CjDropshippingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class StoreCategoryJobCJ implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $category_data;
    public $category_id;
    protected $category_name;
    protected $category_id_api;
    protected $created_category;

    public function __construct($category_id, $category_name, $category_id_api, $created_category)
    {
        $this->category_id = $category_id;
        $this->category_name = $category_name;
        $this->category_id_api = $category_id_api;
        $this->created_category = $created_category;
    }

    /**
     * Execute the job.
     *
     * @param $category_id
     * @param $category_name
     * @param $category_id_api
     * @param null $created_category
     * @return false|int
     */
    public function handle()
    {

        try {

            $category_data['id'] = $this->category_id;
            $category_data['name'] = $this->category_name;

            if (is_numeric($this->created_category)) {
                $category_data['parent_id'] = (int)$this->created_category;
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
            if (!isset($this->created_category)) {
                $maxValue += Category::getAll()->whereNull('parent_id')->max('order_by');
            } else {
                $maxValue += Category::getAll()->where('parent_id', $this->created_category)->max('order_by');
            }
            $category_data['order_by'] = $maxValue;

            $category_data['sell_commissions'] = null;
            $category_data['title'] = null;
            $category_data['meta_description'] = null;
            $category_data['meta_keywords'] = null;
            $category_data['appear_on_page'] = 0;
            $category_data['external_id'] = $this->category_id_api;

//            $category = (new Category)->store(
//                collect($category_data)->only('id', 'name', 'parent_id', 'status', 'is_searchable', 'is_featured', 'slug', 'order_by', 'sell_commissions', 'title', 'meta_description', 'meta_keywords', 'appear_on_page', 'external_id')
//                    ->toArray()
//            );

            $category = (new Category)->store(collect($category_data)->only('id', 'name', 'parent_id', 'status', 'is_searchable', 'is_featured', 'slug', 'order_by', 'sell_commissions', 'title', 'meta_description', 'meta_keywords', 'appear_on_page', 'external_id')->toArray());

//            Log::info('does not work');
//            Log::channel('cj_api_categories')->o  oinfo('Category added successfully', ['category_id' => $this->category_id, 'category_name' => $this->category_name, 'category_id_api' => $this->category_id_api, 'created_category' => $this->created_category]);
        } catch (\Exception $exception) {
            Log::info('does not work');

//            Log::channel('cj_api_categories')->info('Error: Category does not added', ['category_id' => $this->category_id, 'category_name' => $this->category_name, 'category_id_api' => $this->category_id_api, 'created_category' => $this->created_category]);
        }

//        return $category_id;

    }
}
