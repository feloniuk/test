<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AjaxCurrencyCourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request = [])
    {
        return [
          'id' => $this->id,
          'base_currency' => $this->baseCurrency,
          'converted_currency' => $this->convertedCurrency,
          'exchange_rate' => formatCurrencyAmount($this->exchange_rate),
        ];
    }
}
