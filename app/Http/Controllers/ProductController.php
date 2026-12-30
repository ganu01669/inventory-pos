<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Support\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id', '');
        $status = $request->query('status', '');

        $categories = Category::orderBy('name')->get(['id', 'name']);

        $products = Product::with('category')
            ->search($search)
            ->when($categoryId !== '', fn ($query) => $query->where('category_id', $categoryId))
            ->when($status === 'low', fn ($query) => $query->whereColumn('stock', '<=', 'min_stock'))
            ->when($status === 'out', fn ($query) => $query->where('stock', 0))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create(): View|RedirectResponse
    {
        $categories = Category::orderBy('name')->get(['id', 'name']);

        if ($categories->isEmpty()) {
            return redirect()
                ->route('categories.create')
                ->with('warning', __('Please create at least one category before adding a product.'));
        }

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $validated['price'] = Currency::toBaseUsd($validated['price']);

            $product = Product::create($validated);

            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => StockMovement::TYPE_IN,
                    'quantity' => $product->stock,
                    'reference' => 'INIT-'.$product->sku,
                    'movement_date' => now()->toDateString(),
                    'notes' => 'Initial stock recorded on product creation.',
                ]);
            }
        });

        return redirect()
            ->route('products.index')
            ->with('success', __('Product created successfully.'));
    }

    public function show(Product $product): View
    {
        $product->load('category');

        $movements = $product->stockMovements()
            ->with('user')
            ->latest('movement_date')
            ->latest('id')
            ->paginate(8);

        return view('products.show', compact('product', 'movements'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $validated['price'] = Currency::toBaseUsd($validated['price']);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', __('Product updated successfully.'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', __('Product deleted successfully.'));
    }
}
