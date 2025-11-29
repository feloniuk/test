<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\CMS\Http\Models\Slide;

class SliderController extends Controller
{


    public function index()
    {
        $cacheKey = 'sliders_data';
        $cacheDuration = now()->addHours(1);

        return Cache::remember($cacheKey, $cacheDuration, function () {
            $sliders = Slide::whereHas('slider', function ($query) {
                $query->where(['slug' => option('default_template_page', 'home-slider')['slider'], 'status' => 'Active']);
            })->get();

            $formattedSliders = [];

            foreach ($sliders as $slider) {
                $sliderData = $slider->toArray();
                $sliderData['image'] = $slider->fileUrl();
                $formattedSliders[] = $sliderData;
            }

            return ['sliders' => $formattedSliders];
        });
    }
}
