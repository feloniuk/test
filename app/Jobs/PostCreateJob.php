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
use Modules\Blog\Http\Models\{
    Blog, BlogCategory
};
use App\Jobs\CategoryAIUpdateJob;
use Illuminate\Support\Carbon;


class PostCreateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public  $category_id;
    public $user_id;
    public $title;

    public function __construct($category_id, $user_id,$title)
    {
        $this->category_id = $category_id;
        $this->user_id = $user_id;
        $this->title = $title;
    }

    public function handle()
    {
        $openaiSettings = \Modules\OpenAI\Entities\OpenAI::first();
        $openAIKey = $openaiSettings ? $openaiSettings->data->openapikey : null;
        $openai = OpenAI::client($openAIKey);

        $category = BlogCategory::where('id',$this->category_id)->first();


        $post['title'] = $this->title;

        $prompt = "Make post for blog with title " . $post['title'] . ' with html tags without title';

        $response = $openai->completions()->create([
            'model' => 'text-davinci-003',
            'prompt' => $prompt,
            'max_tokens' => 1024,
            'n' => 1,
            'stop' => null,
            'temperature' => 0.7,
        ]);

        $post['description'] = $response->choices[0]->text;

        $prompt = "Make slug for title " . $post['title'];

        $response = $openai->completions()->create([
            'model' => 'text-davinci-003',
            'prompt' => $prompt,
            'max_tokens' => 1024,
            'n' => 1,
            'stop' => null,
            'temperature' => 0.7,
        ]);
        $post['slug'] = trim($response->choices[0]->text);

        $prompt = "Make summary for title " . $post['title'];

        $response = $openai->completions()->create([
            'model' => 'text-davinci-003',
            'prompt' => $prompt,
            'max_tokens' => 1024,
            'n' => 1,
            'stop' => null,
            'temperature' => 0.7,
        ]);
        $post['summary'] = trim($response->choices[0]->text);

        Blog::create([
                    'title' => $post['title'],
                    'slug' => $post['slug'],
                    'description' => $post['description'],
                    'user_id' => $this->user_id,
                    'summary' => $post['summary'],
                    'category_id' => $category->id,
        ]);
    }
}
