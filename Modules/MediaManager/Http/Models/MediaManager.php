<?php

namespace Modules\MediaManager\Http\Models;

use App\Models\Model;
use App\Traits\ModelTrait;
use App\Traits\ModelTraits\hasFiles;

class MediaManager extends Model
{
    use ModelTrait, hasFiles;

    protected $table = 'object_files';

    public $timestamps = false;

    public function store($data = []) {
        try {
            return $this->uploadFiles(['isUploaded' => false, 'isOriginalNameRequired' => true, 'isMediaManager' => true, 'thumbnail' => true]);
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }


}
