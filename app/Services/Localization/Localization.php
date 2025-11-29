<?php


namespace App\Services\Localization;


class Localization 
{
    public function locale() {
        $locale = request()->segment(1, "");
        $languages = \App\Models\Language::getAll()->pluck('short_name')->toArray();


        if ($locale && in_array($locale, $languages)) {
            return $locale;
        }

        return "";
    }
}