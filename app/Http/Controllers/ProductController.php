<?php

namespace App\Http\Controllers;

use App\Services\ProductCatalogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductCatalogService $catalogService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category', 'type', 'min_price', 'max_price', 'sort']);
        $products = $this->catalogService->searchProducts($filters, 12);
        $categories = $this->catalogService->getActiveCategories();

        return view('products.index', compact('products', 'categories', 'filters'));
    }

    public function show(string $slug): View
    {
        $detail = $this->catalogService->getProductDetail($slug);

        return view('products.show', $detail);
    }
}
