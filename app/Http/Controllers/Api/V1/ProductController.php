<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\V1\Concerns\FormatsApiResponses;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    use FormatsApiResponses;

    public function categories()
    {
        $items = ProductCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($category) => $this->categoryPayload($category))
            ->values();

        return $this->ok([
            'categories' => $items,
            'data' => $items,
        ]);
    }

    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['seller', 'category'])
            ->where('status', 'active')
            ->latest();

        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%'.$request->string('location')->toString().'%');
        }

        $products = $query->paginate((int) $request->input('per_page', 20));
        $data = collect($products->items())->map(fn ($product) => $this->productPayload($product))->values();

        return $this->ok([
            'products' => $data,
            'data' => $data,
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['seller', 'category']);

        return $this->ok([
            'product' => $this->productPayload($product),
            'data' => $this->productPayload($product),
        ]);
    }

    public function myListings(Request $request)
    {
        $products = Product::query()
            ->with(['seller', 'category'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn ($product) => $this->productPayload($product))
            ->values();

        return $this->ok([
            'products' => $products,
            'data' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'category' => ['required_without:category_id', 'string', 'exists:product_categories,slug'],
            'category_id' => ['nullable', 'integer', 'exists:product_categories,id'],
            'location' => ['required', 'string', 'max:255'],
            'image_urls' => ['nullable', 'array'],
            'image_urls.*' => ['string', 'max:2048'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'is_organic' => ['nullable', 'boolean'],
        ]);

        $categoryId = $validated['category_id'] ?? ProductCategory::where('slug', $validated['category'])->value('id');

        $product = Product::create([
            'user_id' => $request->user()->id,
            'category_id' => $categoryId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'location' => $validated['location'],
            'image_urls' => $validated['image_urls'] ?? [],
            'stock_quantity' => $validated['stock_quantity'] ?? 0,
            'is_organic' => $validated['is_organic'] ?? false,
            'status' => 'active',
        ])->load(['seller', 'category']);

        return $this->ok([
            'message' => 'Tangazo la bidhaa limeongezwa.',
            'product' => $this->productPayload($product),
            'data' => $this->productPayload($product),
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProductOwner($request, $product);

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'unit' => ['sometimes', 'string', 'max:50'],
            'category' => ['nullable', 'string', 'exists:product_categories,slug'],
            'category_id' => ['nullable', 'integer', 'exists:product_categories,id'],
            'location' => ['sometimes', 'string', 'max:255'],
            'image_urls' => ['nullable', 'array'],
            'image_urls.*' => ['string', 'max:2048'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'is_organic' => ['nullable', 'boolean'],
            'status' => ['nullable', Rule::in(['active', 'sold', 'paused'])],
        ]);

        if (isset($validated['category'])) {
            $validated['category_id'] = ProductCategory::where('slug', $validated['category'])->value('id');
            unset($validated['category']);
        }

        $product->update($validated);
        $product->load(['seller', 'category']);

        return $this->ok([
            'message' => 'Tangazo limesasishwa.',
            'product' => $this->productPayload($product),
            'data' => $this->productPayload($product),
        ]);
    }

    public function destroy(Request $request, Product $product)
    {
        $this->authorizeProductOwner($request, $product);
        $product->delete();

        return $this->ok(['message' => 'Tangazo limefutwa.']);
    }

    private function authorizeProductOwner(Request $request, Product $product): void
    {
        abort_if($request->user()->id !== $product->user_id && $request->user()->role !== 'admin', 403, 'Huruhusiwi kufanya kitendo hiki.');
    }

    private function productPayload(Product $product): array
    {
        return [
            'id' => (string) $product->id,
            'title' => $product->title,
            'description' => $product->description,
            'price' => (float) $product->price,
            'unit' => $product->unit,
            'category' => $product->category?->slug ?? 'crops',
            'category_label' => $product->category?->label,
            'sellerId' => (string) $product->user_id,
            'seller_id' => (string) $product->user_id,
            'sellerName' => $product->seller?->name ?? 'M-Konekt Seller',
            'seller_name' => $product->seller?->name ?? 'M-Konekt Seller',
            'sellerPhone' => $product->seller?->phone ?? '',
            'seller_phone' => $product->seller?->phone ?? '',
            'location' => $product->location,
            'imageUrls' => $product->image_urls ?? [],
            'image_urls' => $product->image_urls ?? [],
            'stockQuantity' => (int) $product->stock_quantity,
            'stock_quantity' => (int) $product->stock_quantity,
            'isOrganic' => (bool) $product->is_organic,
            'is_organic' => (bool) $product->is_organic,
            'rating' => (float) $product->rating,
            'reviewCount' => (int) $product->review_count,
            'review_count' => (int) $product->review_count,
            'status' => $product->status,
            'created_at' => optional($product->created_at)->toIso8601String(),
        ];
    }

    private function categoryPayload(ProductCategory $category): array
    {
        return [
            'id' => $category->slug,
            'database_id' => $category->id,
            'label' => $category->label,
            'emoji' => $category->emoji,
            'description' => $category->description,
            'post_count' => null,
        ];
    }
}
