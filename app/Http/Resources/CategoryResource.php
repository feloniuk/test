<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'parent' => optional($this->category)->name,
            'parent_id' => $this->parent_id,
            'order_by' => $this->order_by,
            'item_count' => $this->item_counts,
            'status' => $this->status,
            'title' => $this->title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'appear_on_page' => $this->appear_on_page,
            'is_searchable' => $this->is_searchable == 1 ? __('Yes') : __('No'),
            'created_at' => $this->format_created_at,
            'picture_url' => $this->fileUrl(),
        ];
    }
}
