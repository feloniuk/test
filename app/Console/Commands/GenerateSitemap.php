<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;
use Modules\Blog\Http\Models\Blog;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Modules\CMS\Http\Models\{
    Page
};

class GenerateSitemap extends Command
{
    public $data = [];
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $sitemap = Sitemap::create();
        $this->data['page'] = Page::getAll();
        foreach ($this->data['page'] as $page) {
            if($page->status === 'Active'){

                $sitemap->add(
                    Url::create("/page/{$page->slug}")
                        ->setPriority(0.9)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                );
            }
        }

        Blog::get()->each(function (Blog $blog) use ($sitemap) {
            $sitemap->add(
                Url::create("/blog/details/{$blog->slug}")
                    ->setPriority(0.5)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
            );
        });

        Category::get()->each(function (Category $category) use ($sitemap) {
            $sitemap->add(
                Url::create("/search-products?categories={$category->slug}")
                    ->setPriority(0.2)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
            );
        });

        Product::get()->each(function (Product $product) use ($sitemap) {
            $sitemap->add(
                Url::create("/products/{$product->slug}")
                    ->setPriority(1)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
            );
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));
    }
}
