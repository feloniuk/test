<?php
namespace App\Services\Admin\Products\Create;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\Actions\Facades\ProductActionFacade as ProductAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class ProductResponseService
{
    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function handle(): JsonResponse
    {
        $product = $this->createProduct();
        $this->createProductCategory($product);

        $response = $this->updateProductPermalink($product);

        if ($this->request->action) {
            $response = $this->executeAction();
        }

        $data = $this->getResponseData($response, $product);

        return $this->createJsonResponse($data);
    }

    private function createProduct(): Product
    {
        return Product::create([
            'name' => $this->request->name ?? 'Untitled product',
            'status' => 'Draft',
        ]);
    }

    private function createProductCategory(Product $product): void
    {
        ProductCategory::create([
            'product_id' => $product->id,
            'category_id' => 1
        ]);
    }

    private function updateProductPermalink(Product $product): JsonResponse
    {
        $this->request->merge([
            'permalink' => $product->name,
            'code' => $product->code,
        ]);

        return ProductAction::execute('updatePermalink', $this->request);
    }

    private function executeAction(): JsonResponse
    {
        $action = $this->request->action;
        return ProductAction::execute($action, $this->request);
    }

    private function getResponseData(JsonResponse $response, Product $product): array
    {
        $data = json_decode($response->getContent(), true);

        $product = $this->getProductById($product->id);

        $data['response']['url'] = $this->generateProductEditUrl($product);
        $data['response']['permalink'] = $product->slug;
        $data['response']['previewUrl'] = $this->generateProductPreviewUrl($product);
        $data['response']['name'] = $product->name;

        return $data;
    }

    private function getProductById(int $id): Product
    {
        return Product::find($id);
    }

    private function generateProductEditUrl(Product $product): string
    {
        return route('products.edit-action', ['code' => $product->code]);
    }

    private function generateProductPreviewUrl(Product $product): string
    {
        return route('site.productDetails', ['slug' => $product->slug]);
    }

    private function createJsonResponse(array $data): JsonResponse
    {
        return response()->json($data);
    }
}
