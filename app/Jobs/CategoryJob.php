<?php

namespace App\Jobs;

use App\Services\HelperAPIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use OpenAI;
use App\models\Category;

class CategoryJob implements ShouldQueue
{

    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    const OPENAI_MODEL = 'text-davinci-003';
    const OPENAI_DELAY = 1000000; // 1 second in microseconds

    private $category;
    private $openAIKey;
    private $openapiModel;
    private $openaiDelay;
    private $sandbox;

    public function __construct($category)
    {
        $openaiSettings = \Modules\OpenAI\Entities\OpenAI::first();

        $this->sandbox      = (int) (!isset($openaiSettings->data->sandbox) ? 1 : $openaiSettings->data->sandbox);
        $this->openAIKey    = empty($openaiSettings->data->openapikey) ? null : $openaiSettings->data->openapikey;
        $this->openapiModel = empty($openaiSettings->data->openapiModel) ? self::OPENAI_MODEL : $openaiSettings->data->openapiModel;
        $this->openaiDelay  = empty($openaiSettings->data->openaiDelay) ? self::OPENAI_DELAY : $openaiSettings->data->openaiDelay;

        $this->category = $category;
    }

    public function handle()
    {
        $this->generateCategoryMeta('Seo Meta title', 'title');
        $this->generateCategoryMeta('Seo Meta description', 'meta_description');
        $this->generateCategoryMeta('Meta keywords for product categor', 'meta_keywords', 256);

        $this->category->update();
    }

    private function generateCategoryMeta($promptPrefix, $propertyName, $maxTokens = 1024)
    {
        $prompt   = "$promptPrefix for {$this->category->name} for site Cool Orca";
        $response = $this->getOpenAIResponse($prompt, $maxTokens);

        $this->category[$propertyName] = trim($response);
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
}
