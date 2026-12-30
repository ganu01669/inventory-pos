<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMovement\StoreStockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $type = $request->query('type', '');
        $productId = $request->query('product_id', '');

        $products = Product::orderBy('name')->get(['id', 'sku', 'name']);

        $movements = StockMovement::with(['product', 'user'])
            ->search($search)
            ->when(
                in_array($type, [StockMovement::TYPE_IN, StockMovement::TYPE_OUT], true),
                fn ($query) => $query->where('type', $type)
            )
            ->when($productId !== '', fn ($query) => $query->where('product_id', $productId))
            ->latest('movement_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('stock-movements.index', compact('movements', 'products', 'search', 'type', 'productId'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $products = Product::orderBy('name')->get(['id', 'sku', 'name', 'stock', 'unit']);

        if ($products->isEmpty()) {
            return redirect()
                ->route('products.create')
                ->with('warning', __('Please create at least one product before recording stock movements.'));
        }

        $selectedProductId = $request->query('product_id', '');
        $selectedType = in_array($request->query('type'), [StockMovement::TYPE_IN, StockMovement::TYPE_OUT], true)
            ? $request->query('type')
            : StockMovement::TYPE_IN;

        return view('stock-movements.create', compact('products', 'selectedProductId', 'selectedType'));
    }

    public function store(StoreStockMovementRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === StockMovement::TYPE_OUT && $quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => __('Insufficient stock. Available stock for :product is :stock :unit.', [
                        'product' => $product->name,
                        'stock' => $product->stock,
                        'unit' => $product->unit,
                    ]),
                ]);
            }

            if ($validated['type'] === StockMovement::TYPE_IN) {
                $product->increment('stock', $quantity);
            } else {
                $product->decrement('stock', $quantity);
            }

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => $validated['type'],
                'quantity' => $quantity,
                'reference' => $validated['reference'] ?? null,
                'movement_date' => $validated['movement_date'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        $message = $validated['type'] === StockMovement::TYPE_IN
            ? __('Stock In recorded successfully and product stock has been updated.')
            : __('Stock Out recorded successfully and product stock has been updated.');

        return redirect()
            ->route('stock-movements.index')
            ->with('success', $message);
    }
}
