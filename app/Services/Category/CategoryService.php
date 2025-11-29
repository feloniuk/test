<?php

namespace App\Services\Category;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Stripe\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryService
{

    public static function getParentCategory($locale, $count = 0, $relations = false, $type = 'web'): array
    {

        $locale = is_string($locale) ? $locale : app()->getLocale();
        $cacheKey = "categories.parents{$count}.{$relations}.{$type}.{$locale}";

        return Cache::remember($cacheKey, now()->addDays(4), function() use ($count, $relations, $type, $locale) {
            $categories = Category::parents($count,$relations, $type);
            $arr = [];
            foreach ($categories as $category){
                $category_id = $category->id;
                $arr[] = [
                    "id" => $category_id,
                    "name" => Str::limit( trans($category->name, [], $locale), 25, '...'),
                    "slug" => $category->slug,
                    "image" => $category->fileUrl(),
                    "count" => Category::children_exist($category_id),
                ];
            }

            return $arr;
        });


    }

    public static function getChildCategory($locale, $parent_id, $count = 0, $relations = false, $type = 'web'): array
    {
        $cacheKey = "categories.child.{$parent_id}.{$count}.{$relations}.{$type}.{$locale}";
        return Cache::remember($cacheKey, now()->addDays(4), function() use ($parent_id, $count, $relations, $type, $locale) {
            $categories = Category::childs($parent_id,$count,$relations, $type);
            $arr = [];
            foreach ($categories as $category){

                $child_categories = $category->childrenCategories;
                $child_categories_array = [];
                foreach ($child_categories as $child_category){
                    $child_categories_array[] = [
                        'id' => $child_category->id,
                        'name' => trans($child_category->name, [], $locale),
                        'slug' => $child_category->slug,
                    ];
                }
                $arr[] = [
                    "id" => $category->id,
                    "parent_id" => $category->parent_id,
                    "name" => trans($category->name, [], $locale),
                    "slug" => $category->slug,
                    "image" => $category->fileUrl(),
                    'child' => $child_categories_array
                ];
            }

            return $arr;
        });

    }

    public static function writeCategoryNamesToJson()
    {
        $categories = Category::all();

        $categoryArray = [];
        foreach ($categories as $category) {
            $categoryArray[$category->name] = $category->name;
        }

        $json = json_encode($categoryArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $filename = 'category_names.json';

        File::put($filename, $json);

        echo "Category names have been written to {$filename}." . PHP_EOL;
    }
}
