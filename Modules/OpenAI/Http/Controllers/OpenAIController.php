<?php

namespace Modules\OpenAI\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Addons\Entities\Addon;
use Modules\OpenAI\Entities\OpenAI;
use Modules\OpenAI\Entities\OpenAIBody;
use Modules\OpenAI\Http\Requests\OpenAIRequest;

class OpenAIController extends Controller
{

    /**
     * Store a newly created resource in storage.
     *
     * @param OpenAIRequest $request
     *
     * @return mixed
     */
    public function store(OpenAIRequest $request)
    {
        $openaiBody = new OpenAIBody($request);

        OpenAI::updateOrCreate(
            ['alias' => 'openai'],
            [
                'name'          => 'OpenAI',
                'openapikey'    => $request->openapikey,
                'instruction'   => $request->instruction,
                'status'        => $request->status,
                'sandbox'       => $request->sandbox,
                'image'         => 'thumbnail.png',
                'data'          => json_encode($openaiBody)
            ]
        );

        return back()->with(['AddonStatus' => 'success', 'AddonMessage' => __('OpenAI settings updated.')]);
    }

    /**
     * Returns form for the edit modal
     *
     * @param Request
     *
     * @return JsonResponse
     */
    public function edit(Request $request)
    {

        try {
            $module = OpenAI::first()->data;
        } catch (\Exception $e) {
            $module = null;
        }
        $addon = Addon::findOrFail('openai');

        return response()->json(
                [
                    'html'   => view('gateway::partial.form', compact('module', 'addon'))->render(),
                    'status' => true
                ], 200
        );
    }
}
