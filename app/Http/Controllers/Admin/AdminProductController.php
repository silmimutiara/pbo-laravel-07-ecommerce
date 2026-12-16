<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Products\Product as DomainProduct;
use App\Exceptions\CheckoutException;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\Admin\AdminProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    public function __construct(
        private readonly AdminProductService $productService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category_id', 'product_type', 'status']);
        $products = $this->productService->listProducts($filters, 10);
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'filters'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:80', 'unique:products,sku'],
            'product_type' => ['required', 'in:physical,digital'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required_if:product_type,physical', 'nullable', 'integer', 'min:0'],
            'weight_grams' => ['required_if:product_type,physical', 'nullable', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'digital_file' => ['required_if:product_type,digital', 'nullable', 'file', 'mimes:pdf,zip,txt,doc,docx,ppt,pptx,xlsx', 'max:10240'],
            'description' => ['required', 'string'],
            'seller_name' => ['nullable', 'string', 'max:150'],
            'seller_city' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'is_recommended' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_recommended'] = $request->boolean('is_recommended');

        try {
            $this->productService->createProduct(
                $validated,
                $request->file('image'),
                $request->file('digital_file')
            );

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk baru berhasil ditambahkan.');
        } catch (CheckoutException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'reviews.user']);
        $domainProduct = DomainProduct::fromEloquent($product);

        return view('admin.products.show', [
            'product' => $product,
            'domainProduct' => $domainProduct,
            'estimatedShipping' => $domainProduct->calculateShipping(1),
            'fulfillmentLabel' => $domainProduct->getFulfillmentLabel(),
        ]);
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product->id)],
            'product_type' => ['required', 'in:physical,digital'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required_if:product_type,physical', 'nullable', 'integer', 'min:0'],
            'weight_grams' => ['required_if:product_type,physical', 'nullable', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'digital_file' => ['nullable', 'file', 'mimes:pdf,zip,txt,doc,docx,ppt,pptx,xlsx', 'max:10240'],
            'description' => ['required', 'string'],
            'seller_name' => ['nullable', 'string', 'max:150'],
            'seller_city' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'is_recommended' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_recommended'] = $request->boolean('is_recommended');

        try {
            $this->productService->updateProduct(
                $product,
                $validated,
                $request->file('image'),
                $request->file('digital_file')
            );

            return redirect()->route('admin.products.index')
                ->with('success', 'Data produk berhasil diperbarui.');
        } catch (CheckoutException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            $this->productService->deleteProduct($product);

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil dihapus.');
        } catch (CheckoutException $e) {
            return redirect()->route('admin.products.index')
                ->with('error', $e->getMessage());
        }
    }
}
