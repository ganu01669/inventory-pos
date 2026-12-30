<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExchangeRate\StoreExchangeRateRequest;
use App\Http\Requests\ExchangeRate\UpdateExchangeRateRequest;
use App\Models\ExchangeRate;
use App\Support\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExchangeRateController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $activeRate = ExchangeRate::with('editor')
            ->where('is_active', true)
            ->first();

        $exchangeRates = ExchangeRate::with('editor')
            ->search($search)
            ->orderByDesc('is_active')
            ->latest('effective_date')
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('exchange-rates.index', compact('exchangeRates', 'activeRate', 'search'));
    }

    public function create(): View
    {
        return view('exchange-rates.create');
    }

    public function store(StoreExchangeRateRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $hasActive = ExchangeRate::where('is_active', true)->exists();
            $shouldActivate = $request->boolean('is_active') || ! $hasActive;

            if ($shouldActivate) {
                ExchangeRate::where('is_active', true)->update(['is_active' => false]);
            }

            ExchangeRate::create([
                'base_currency' => 'USD',
                'target_currency' => 'IDR',
                'rate' => $request->validated('rate'),
                'effective_date' => $request->validated('effective_date'),
                'is_active' => $shouldActivate,
                'notes' => $request->validated('notes'),
                'updated_by' => Auth::id(),
            ]);
        });

        Currency::flushCache();

        return redirect()
            ->route('exchange-rates.index')
            ->with('success', __('Exchange rate saved successfully.'));
    }

    public function edit(ExchangeRate $exchangeRate): View
    {
        return view('exchange-rates.edit', compact('exchangeRate'));
    }

    public function update(UpdateExchangeRateRequest $request, ExchangeRate $exchangeRate): RedirectResponse
    {
        DB::transaction(function () use ($request, $exchangeRate) {
            $shouldActivate = $exchangeRate->is_active || $request->boolean('is_active');

            if ($shouldActivate && ! $exchangeRate->is_active) {
                ExchangeRate::where('is_active', true)->update(['is_active' => false]);
            }

            $exchangeRate->update([
                'rate' => $request->validated('rate'),
                'effective_date' => $request->validated('effective_date'),
                'is_active' => $shouldActivate,
                'notes' => $request->validated('notes'),
                'updated_by' => Auth::id(),
            ]);
        });

        Currency::flushCache();

        return redirect()
            ->route('exchange-rates.index')
            ->with('success', __('Exchange rate updated successfully.'));
    }

    public function activate(ExchangeRate $exchangeRate): RedirectResponse
    {
        DB::transaction(function () use ($exchangeRate) {
            ExchangeRate::where('is_active', true)->update(['is_active' => false]);

            $exchangeRate->update([
                'is_active' => true,
                'updated_by' => Auth::id(),
            ]);
        });

        Currency::flushCache();

        return redirect()
            ->route('exchange-rates.index')
            ->with('success', __('Active exchange rate switched successfully.'));
    }

    public function destroy(ExchangeRate $exchangeRate): RedirectResponse
    {
        if ($exchangeRate->is_active) {
            return back()->with('error', __('Cannot delete the currently active exchange rate.'));
        }

        $exchangeRate->delete();

        return redirect()
            ->route('exchange-rates.index')
            ->with('success', __('Exchange rate deleted successfully.'));
    }
}
