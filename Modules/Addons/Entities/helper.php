<?php

if (!function_exists('addonThumbnail')) {

    function addonThumbnail($name)
    {
        $path = join(DIRECTORY_SEPARATOR, ['Modules', $name, 'Resources', 'assets', 'thumbnail.png']);

        $sourceFile      = base_path() . DIRECTORY_SEPARATOR . $path;
        $destinationDir  = base_path() . "/storage/app/public/modules";
        $destinationFile = "{$destinationDir}/{$name}.png";

        $patch_url = "storage/modules/{$name}.png";

        if (file_exists($destinationFile)) {
            return url($patch_url);
        }

        if (!is_dir($destinationDir)) {
            mkdir($destinationDir);
        }

        if (file_exists($sourceFile)) {
            if (copy($sourceFile, $destinationFile)) {
                return url($patch_url);
            }
        }

        return url("dist/img/default-image.png");
    }
}


if (!function_exists('settingsModalLink')) {

    function settingsModalLink($option)
    {
        if (isset($option['url']) && Route::has($option['url'])) {
            return route($option['url']);
        } elseif (!isset($option['url'])) {
            return 'javascript:void()';
        } else {
            return $option['url'];
        }
    }
}


if (!function_exists('settingModalStatus')) {

    function settingModalStatus($option)
    {
        if (isset($option['type'])) {
            if ($option['type'] == 'modal') {
                return true;
            }
        }
        return false;
    }
}
