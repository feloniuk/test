<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use OpenAI;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ProcessTranslateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $category;
    public $openAIKey;
    public $openAI;
    public $targetLang;

    public function __construct($category, $targetLang)
    {
        $openaiSettings = \Modules\OpenAI\Entities\OpenAI::first();

        $this->openAIKey  = $openaiSettings ? $openaiSettings->data->openapikey : null;
        $this->category   = $category;
        $this->targetLang = $targetLang;
    }

    public function handle()
    {
        $previousRequestTime = cache('openai_request_time');

        if ($previousRequestTime) {
            $timeSinceLastRequest = now()->diffInSeconds($previousRequestTime);
            $delay = max(0, 21 - $timeSinceLastRequest);
            sleep($delay);
        }

        $jsonFilePath = public_path('category_translations.json');
        $jsonData = json_decode(File::get($jsonFilePath), true) ?: [];

        try {
        $openai = OpenAI::client($this->openAIKey);

        $prompt = "Translate the following to " . $this->targetLang . ": " . $this->category->name;

        $response = $openai->completions()->create([
            'model' => 'text-davinci-003',
            'prompt' => $prompt,
            'max_tokens' => 200,
            'n' => 1,
            'stop' => null,
            'temperature' => 0,
        ]);

        $translatedName = trim($response->choices[0]->text);

        $translationData = [
            $this->category->name => $translatedName
        ];

        $jsonData[$this->category->name] = $translatedName;

        $updatedJsonData = json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        File::put($jsonFilePath, $updatedJsonData);

        cache(['openai_request_time' => now()], now()->addSeconds(30));
        } catch (\Exception $e) {
                Log::error('Translation API error:', ['exception' => $e->getMessage()]);
                sleep(450);
                $this->release(0); // Release the job for immediate retry
        }
    }
}
