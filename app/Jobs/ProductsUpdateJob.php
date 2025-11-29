<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\ProductMeta;
use App\Services\HelperAPIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use OpenAI;

class ProductsUpdateJob implements ShouldQueue
{

    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;
    private const OPENAI_MODEL = 'text-davinci-003';
    private const OPENAI_DELAY = 20000000; // 20000000 20 seconds

    public $product;
    private $openAIKey;
    private $openapiModel;
    private $openaiDelay;
    private $sandbox;
    private $channel;

    public function __construct($product)
    {
        $openaiSettings = \Modules\OpenAI\Entities\OpenAI::first();

        $this->sandbox      = (int) (!isset($openaiSettings->data->sandbox) ? 1 : $openaiSettings->data->sandbox);
        $this->openAIKey    = empty($openaiSettings->data->openapikey) ? null : $openaiSettings->data->openapikey;
        $this->openapiModel = empty($openaiSettings->data->openapiModel) ? self::OPENAI_MODEL : $openaiSettings->data->openapiModel;
        $this->openaiDelay  = empty($openaiSettings->data->openaiDelay) ? self::OPENAI_DELAY : $openaiSettings->data->openaiDelay;
        $this->product      = $product;
    }

    public function handle()
    {
        $channel = Log::build([
                'driver' => 'single',
                'path'   => storage_path('logs/gptChat.log'),
        ]);
        try {
            Log::stack(['slack', $channel])->
                info('ProductsUpdateJob '.$this->sandbox.' processed for product ID: ' . $this->product->id .
                    ' code- ' . $this->product->code . ' time-' . date("Y-m-d H:i:s"));

            $this->updateDescription();
            $this->updateSummary();
            $this->updateMetaTitle();
            $this->updateMetaDescription();
            $this->updateMetaKeywords();

            $this->product->update();
            $this->updateProductMeta();
        } catch (Exception $ex) {
            report($ex);
        }
    }

    private function updateDescription()
    {
        $prompt = "Description for " . $this->product->name . ' for site Cool Orca';
        $this->updateProductAttribute('description', $prompt);
    }

    private function updateSummary()
    {
        $prompt = "Summary for " . $this->product->name . ' for site Cool Orca';
        $this->updateProductAttribute('summary', $prompt);
    }

    private function updateMetaTitle()
    {
        $prompt = "Meta title for product {$this->product->name}  without";
        $this->updateProductMetaAttribute('title', $prompt);
    }

    private function updateMetaDescription()
    {
        $prompt = "Meta description for product {$this->product->name} without";
        $this->updateProductMetaAttribute('description', $prompt);
    }

    private function updateMetaKeywords()
    {
        $prompt = "Meta keywords for product {$this->product->name} without";
        $this->updateProductMetaAttribute('keywords', $prompt, 256, 0.4);
    }

    private function updateProductAttribute($attribute, $prompt)
    {
        $this->product->$attribute = $this->getOpenAIResponse($prompt);
    }

    private function updateProductMetaAttribute($key, $prompt, $maxTokens = 1024, $temperature = 0.7)
    {

        $this->productMeta[$key] = $this->getOpenAIResponse($prompt, $maxTokens, $temperature);
    }

    private function getOpenAIResponse($prompt, $maxTokens = 1024, $temperature = 0.7)
    {

        if ($this->sandbox) {
            return $prompt;
        }

        $openai = OpenAI::client($this->openAIKey);

        usleep($this->openaiDelay);

        $response = $openai->completions()->create([
            'model'       => $this->openapiModel,
            'prompt'      => $prompt,
            'max_tokens'  => $maxTokens,
            'n'           => 1,
            'stop'        => null,
            'temperature' => $temperature,
        ]);

        return trim($response->choices[0]->text);
    }

    private function updateProductMeta()
    {
        $productMeta = ProductMeta::where(['product_id' => $this->product->id, 'key' => 'meta_seo'])->first();
        $metaImage   = is_array($this->product->meta_image) ? current($this->product->meta_image) : false;

        $productMetaValue = [
            'title'       => $this->productMeta['title'],
            'description' => $this->productMeta['description'],
            'keywords'    => $this->productMeta['keywords'],
        ];

        // Check if 'image' key is present in meta_image and not present in meta_seo
        if ($metaImage && !isset($productMeta->value['image'])) {
            $productMetaValue['image'] = $metaImage;
        }

        if ($productMeta) {
            $productMeta->value = json_encode($productMetaValue);
            $productMeta->type  = 'array';
            $productMeta->update();
        } else {
            ProductMeta::create([
                'product_id' => $this->product->id,
                'type'       => 'array',
                'key'        => 'meta_seo',
                'value'      => json_encode($productMetaValue),
            ]);
        }
    }
}
