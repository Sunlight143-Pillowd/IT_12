<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PcBuild;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');
        $quotations = Quotation::query()
            ->with('employee')
            ->withCount('items')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_contact', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('employee', function (Builder $employeeQuery) use ($search): void {
                            $employeeQuery->where('name', 'like', "%{$search}%");
                        });

                    if (ctype_digit($search)) {
                        $query->orWhere('id', (int) $search);
                    }
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('quotations', compact('quotations', 'search'));
    }

    public function create(Request $request): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->inStock()
            ->orderBy('name')
            ->get();
        $creatorName = $request->user()->name;

        return view('quotation-create', compact('products', 'creatorName'));
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load('items', 'employee');

        return view('quotation-show', compact('quotation'));
    }

    public function builds(Quotation $quotation): View
    {
        $contact = trim((string) $quotation->customer_contact);
        $customerEmail = filter_var($contact, FILTER_VALIDATE_EMAIL)
            ? strtolower($contact)
            : null;

        if ($customerEmail === null && $contact !== '') {
            $customerEmail = Customer::query()
                ->whereRaw('LOWER(phone) = ?', [strtolower($contact)])
                ->value('email');
            $customerEmail = $customerEmail !== null ? strtolower(trim($customerEmail)) : null;
        }

        $buildsQuery = PcBuild::query()
            ->with('items.product')
            ->latest();

        if ($customerEmail !== null) {
            $buildsQuery->where(function ($query) use ($customerEmail): void {
                $query->whereRaw('LOWER(customer_email) = ?', [$customerEmail])
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->whereRaw('LOWER(email) = ?', [$customerEmail]));
            });
        } else {
            $buildsQuery->whereRaw('LOWER(customer_name) = ?', [strtolower($quotation->customer_name)]);
        }

        $builds = $buildsQuery->get();

        return view('quotation-builds', compact('quotation', 'builds'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cart_json' => ['required', 'string'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_address' => ['nullable', 'string', 'max:255'],
            'customer_contact' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $items = json_decode($data['cart_json'], true);

        if (! is_array($items) || empty($items)) {
            return back()->with('error', 'Add at least one item to the quotation.');
        }

        $total = 0.0;
        foreach ($items as $item) {
            $product = Product::find($item['product_id'] ?? null);
            if (! $product) {
                return back()->with('error', 'One of the quoted products is unavailable.');
            }
            $total += $product->price * ((int) ($item['quantity'] ?? 0));
        }

        return DB::transaction(function () use ($data, $items, $total) {
            $quotation = Quotation::create([
                'employee_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'customer_address' => $data['customer_address'] ?? null,
                'customer_contact' => $data['customer_contact'] ?? null,
                'notes' => $data['notes'] ?? null,
                'total_amount' => $total,
            ]);

            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = (int) ($item['quantity'] ?? 0);
                $subtotal = $product->price * $qty;

                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'description' => $product->description,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }

            return redirect()->route('quotation.index')->with('success', 'Quotation saved successfully.');
        });
    }
}
