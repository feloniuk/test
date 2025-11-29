<?php

namespace Modules\Ticket\Http\Models;

use App\Models\Model;

class Priority extends Model
{
	public $timestamps = false;

    public function threads()
    {
        return $this->hasMany('Modules\Ticket\Http\Models\Thread', 'priority_id');
    }


}
