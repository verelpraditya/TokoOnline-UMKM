<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PromoBanner;
use App\Services\CartService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function __invoke(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('products', fn ($query) => $query->where('is_active', true))
            ->with([
                'products' => fn ($query) => $query
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->with([
                        'variants' => fn ($variantQuery) => $variantQuery
                            ->where('is_active', true)
                            ->orderBy('sort_order')
                            ->orderBy('id'),
                    ]),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function (Category $category) {
                $category->setRelation('products', $category->products->filter(fn ($product) => $product->variants->isNotEmpty())->values());

                return $category;
            })
            ->filter(fn ($category) => $category->products->isNotEmpty())
            ->values();

        $banners = PromoBanner::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('store.home', [
            'categories' => $categories,
            'banners' => $banners,
            'cartSummary' => $this->cartService->summary(),
        ]);
    }
}
