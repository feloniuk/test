<?php


namespace App\Listeners;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;


class CacheClearedListener
{
    /**
     * Handle the event.
     * @return void
     */
    public function handle()
    {
        $data = json_decode(Storage::disk('local')->get('cache_cart.json'), true);
        Cache::put(config('cache.prefix') . '.cart', $data);
    }
}
