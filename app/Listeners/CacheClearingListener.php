<?php


namespace App\Listeners;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;


class CacheClearingListener
{
    /**
     * Handle the event.
     * @return void
     */
    public function handle()
    {
        Storage::disk('local')->put('cache_cart.json', json_encode(Cache::get(config('cache.prefix') . '.cart') ?? []));
    }
}
