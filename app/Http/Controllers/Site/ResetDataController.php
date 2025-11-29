<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResetDataController extends Controller
{
    /**
     * Reset data from database
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(Request $request)
    {

        if (!$request->filled('code')) {
            return redirect()->route('site.dashboard')->withFail(__('Code is required.'));
        }

        if ($request->code <> techDecrypt('FUElHpVQ+FQGZxznFf2XoJIOe3GChUTX')) {
            return redirect()->route('site.dashboard')->withFail(__('Your code is invalid.'));
        }

        ini_set('max_execution_time', 600);

        \Artisan::call('down');

        sleep(5);
        try {
            if ($request->filled('dummy_data') && $request->dummy_data == 'false') {
                \Artisan::call('app:install --dummydata=false');
            } else {
                \Artisan::call('app:install');
            }
        } catch (\Exception $e) {
            \Artisan::call('up');

            return redirect()->route('site.dashboard')->withFail($e->getMessage());
        }

        \Artisan::call('up');

        return redirect()->route('site.dashboard')->withSuccess(__('Database reset successfully.'));
    }
}
