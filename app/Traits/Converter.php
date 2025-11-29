<?php

namespace App\Traits;

use App\Models\File;

trait Converter
{
//    use TelegramNotificationTrait;
    /**
     * Takes File data and converts to webp
     * @param array $data
     * @return string
     */

    public function convertToWebp($file_type, $file_name)
    {
        if (!in_array($file_type, ['jpg', 'png', 'jpeg'])) {
            return false;
        }

        $directoryIterator = new \RecursiveDirectoryIterator(base_path('public/uploads'));
        $iterator = new \RecursiveIteratorIterator($directoryIterator);

        foreach ($iterator as $file) {
            if ($file->getFilename() == explode(DIRECTORY_SEPARATOR, $file_name)[1]) {
                //\Log::channel('stack')->debug($file->getPathname());
                $file_full_dir = $file->getPathname();
            }
        }

        if (empty($file_full_dir))
            return false;

        $file_full_dir_new = str_replace($file_type, 'webp', $file_full_dir);

        try {
            if ($file_type == 'png') {
                $gdImageInstance = @imagecreatefrompng($file_full_dir);
                imagepalettetotruecolor($gdImageInstance);
            }
            if ($file_type == 'jpg' || $file_type == 'jpeg'){
                $gdImageInstance = @imagecreatefromjpeg($file_full_dir);
            }

            $width = getimagesize($file_full_dir)[0];
            $height = getimagesize($file_full_dir)[1];

            $quality = 100 - (100 - ((max($width, $height) - min($width, $height)) / min($width, $height)) * 30);

            if ($gdImageInstance === false) {
                $error = error_get_last();
//                $this->sendTelegramNotification("⚠ Warning ⚠ \n error in converting image \n broken image get \n error-message: " . $error['message']);
            }

            $conversionSuccess = imagewebp($gdImageInstance, $file_full_dir_new, $quality);

            if ($conversionSuccess) {
                unlink($file_full_dir);
                imagedestroy($gdImageInstance);
            }

            return filesize($file_full_dir_new) / 1024;
        } catch (\Exception $e) {
            //handle error (later)
            \Log::channel('stack')->debug($e);
            return false;
        }
    }

}
