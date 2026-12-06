<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Tarandaly\DataApi\Changes\Change;
use Tarandaly\DataApi\Console\TokenCommand;

/**
 * A page to watch the shop's data while Tarandaly changes it, and to change it from the web side.
 * It has no login, so it only answers in the local and testing environments.
 */
class ShopController extends Controller
{
    public function index(): View
    {
        $this->localOnly();

        return view('shop', [
            'address' => TokenCommand::address(),
            'counts' => [
                'customers' => Customer::query()->count(),
                'products' => Product::query()->count(),
                'invoices' => Invoice::query()->count(),
            ],
            'customers' => Customer::query()->with('country')->latest('updated_at')->latest('id')->limit(12)->get(),
            'products' => Product::query()->latest('updated_at')->orderBy('sku')->limit(12)->get(),
            'invoices' => Invoice::query()->with('customer')->latest('updated_at')->latest('id')->limit(12)->get(),
            'changes' => Change::query()->orderByDesc('id')->limit(12)->get(),
            'countries' => Country::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        $this->localOnly();

        $values = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255', 'unique:customers,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
        ]);
        $customer = Customer::query()->create($values + ['status' => 'active', 'tags' => []]);

        return redirect()->route('shop')
            ->with('status', "Customer \"{$customer->name}\" added. Tarandaly receives it at its next check for changes.");
    }

    private function localOnly(): void
    {
        abort_unless(app()->environment('local', 'testing'), 404);
    }
}
