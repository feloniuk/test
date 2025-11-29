<?php

namespace Modules\OpenAI\Entities;

use Modules\Gateway\Entities\GatewayBody;

class OpenAIBody extends GatewayBody
{
    public $openapikey;
    public $openapi_model;
    public $openai_delay;
    public $openapi_temperature;
    public $instruction;
    public $status;
    public $sandbox;

    public function __construct($request)
    {
        $this->openapikey = $request->openapikey;
        $this->openapi_model = $request->openapi_model;
        $this->openai_delay = $request->openai_delay;
        $this->instruction = $request->instruction;
        $this->vendorproduct = $request->vendorproduct;
        $this->status = $request->status;
        $this->sandbox = $request->sandbox;
    }
}
