<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\Category\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; 


class CategoryController extends Controller
{
    public function loadParentCategories(string $locale): array
    {
        return CategoryService::getParentCategory($locale, 0, false);
    }

    public function loadChildCategories(string $locale, int $parent_id): array
    {
        return CategoryService::getChildCategory($locale, $parent_id, 0, true);
    }

    public function categoriesJson() {
        return CategoryService::writeCategoryNamesToJson();
    }
}
