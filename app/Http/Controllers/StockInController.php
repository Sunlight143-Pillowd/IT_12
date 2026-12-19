<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::query()->where('is_active', true)->orderBy('name')->get();
        $stockIns = StockIn::with('items.product', 'employee', 'supplier')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('stock-in', compact('products', 'stockIns', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_name' => ['required', 'string', 'max:150'],
            'supplier_contact' => ['nullable', 'string', 'max:150'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'invoice_number' => ['required', 'string', 'max:100', Rule::unique('stock_ins')->where('supplier_name', $request->input('supplier_name'))],
            'received_at' => ['required', 'date'],
            'delivery_document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'before_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'after_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'items.*.warranty_months' => ['nullable', 'integer', 'min:0', 'max:1200'],
            'items.*.lot_code' => ['nullable', 'string', 'max:100'],
            'items.*.manufactured_at' => ['nullable', 'date'],
            'items.*.warranty_ends_at' => ['nullable', 'date'],
            'items.*.serial_numbers' => ['nullable', 'string', 'max:100000'],
        ]);

        $preparedItems = [];
        $allSerialNumbers = [];

        foreach ($data['items'] as $index => $item) {
            $serialNumbers = array_values(array_filter(array_map(
                static fn (string $serialNumber): string => trim($serialNumber),
                preg_split('/\R/u', $item['serial_numbers'] ?? '') ?: [],
            ), static fn (string $serialNumber): bool => $serialNumber !== ''));
            $product = Product::findOrFail($item['product_id']);

            if ($product->requires_serial && count($serialNumbers) !== (int) $item['quantity']) {
                throw ValidationException::withMessages([
                    "items.$index.serial_numbers" => ["Enter one serial number for each {$product->name} unit received."],
                ]);
            }

            if ($serialNumbers !== [] && count($serialNumbers) !== (int) $item['quantity']) {
                throw ValidationException::withMessages([
                    "items.$index.serial_numbers" => ['Serial number count must match the received quantity.'],
                ]);
            }

            $preparedItems[] = [
                ...$item,
                'serial_numbers' => $serialNumbers,
                'product' => $product,
            ];
            $allSerialNumbers = [...$allSerialNumbers, ...$serialNumbers];
        }

        $duplicateSerials = count($allSerialNumbers) !== count(array_unique($allSerialNumbers));
        $existingSerial = $allSerialNumbers !== [] && ProductUnit::whereIn('serial_number', $allSerialNumbers)->exists();

        if ($duplicateSerials || $existingSerial) {
            throw ValidationException::withMessages([
                'items' => ['Serial numbers must be unique across all received units.'],
            ]);
        }

        DB::transaction(function () use ($request, $data, $preparedItems): void {
            $supplier = isset($data['supplier_id'])
                ? Supplier::findOrFail($data['supplier_id'])
                : Supplier::query()->where('name', $data['supplier_name'])->first();
            $stockIn = StockIn::create([
                'employee_id' => $request->user()->id,
                'supplier_id' => $supplier?->id,
                'supplier_name' => $supplier?->name ?? $data['supplier_name'],
                'supplier_contact' => $supplier?->phone ?? $data['supplier_contact'] ?? null,
                'invoice_number' => $data['invoice_number'],
                'received_at' => $data['received_at'],
                'notes' => $data['notes'] ?? null,
                'delivery_document_path' => $request->file('delivery_document')?->store('stock-ins/documents', 'public'),
                'before_photo_path' => $request->file('before_photo')?->store('stock-ins/photos', 'public'),
                'after_photo_path' => $request->file('after_photo')?->store('stock-ins/photos', 'public'),
            ]);

            foreach ($preparedItems as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item['product_id']);
                $quantity = (int) $item['quantity'];
                $warrantyMonths = $item['warranty_months'] ?? $product->warranty_months;

                $stockInItem = $stockIn->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_cost' => $item['unit_cost'],
                    'warranty_months' => $warrantyMonths,
                ]);
                $warrantyEndsAt = $item['warranty_ends_at'] ?? (
                    $warrantyMonths !== null
                        ? Carbon::parse($data['received_at'])->addMonths((int) $warrantyMonths)->toDateString()
                        : null
                );

                foreach (range(0, $quantity - 1) as $unitIndex) {
                    ProductUnit::create([
                        'stock_in_item_id' => $stockInItem->id,
                        'product_id' => $product->id,
                        'serial_number' => $item['serial_numbers'][$unitIndex] ?? null,
                        'warranty_months' => $warrantyMonths,
                        'lot_code' => $item['lot_code'] ?? null,
                        'manufactured_at' => $item['manufactured_at'] ?? null,
                        'warranty_ends_at' => $warrantyEndsAt,
                        'status' => 'in_stock',
                    ]);
                }

                $product->increment('stock_quantity', $quantity);
            }
        });

        return redirect()->route('stock-in.index')->with('success', 'Delivery recorded and inventory stock updated.');
    }

    public function edit(StockIn $stockIn): View
    {
        $stockIn->load('items.product', 'items.units');
        $suppliers = Supplier::query()->where('is_active', true)->orderBy('name')->get();

        return view('stock-in-edit', compact('stockIn', 'suppliers'));
    }

    public function update(Request $request, StockIn $stockIn): RedirectResponse
    {
        $data = $request->validate([
            'supplier_name' => ['required', 'string', 'max:150'],
            'supplier_contact' => ['nullable', 'string', 'max:150'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'invoice_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('stock_ins')
                    ->where('supplier_name', $request->input('supplier_name'))
                    ->ignore($stockIn->id),
            ],
            'received_at' => ['required', 'date'],
            'delivery_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'before_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'after_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($request->exists('items')) {
            throw ValidationException::withMessages([
                'items' => ['Delivered items cannot be changed after the delivery is recorded.'],
            ]);
        }

        [$oldPaths, $newPaths] = DB::transaction(function () use ($request, $data, $stockIn): array {
            $lockedStockIn = StockIn::query()->lockForUpdate()->findOrFail($stockIn->id);
            $supplier = isset($data['supplier_id'])
                ? Supplier::findOrFail($data['supplier_id'])
                : Supplier::query()->where('name', $data['supplier_name'])->first();

            $oldPaths = [
                'delivery_document_path' => $lockedStockIn->delivery_document_path,
                'before_photo_path' => $lockedStockIn->before_photo_path,
                'after_photo_path' => $lockedStockIn->after_photo_path,
            ];
            $filePaths = [];
            foreach ([
                'delivery_document' => 'delivery_document_path',
                'before_photo' => 'before_photo_path',
                'after_photo' => 'after_photo_path',
            ] as $fileField => $pathField) {
                $filePaths[$pathField] = $request->file($fileField)?->store(
                    $fileField === 'delivery_document' ? 'stock-ins/documents' : 'stock-ins/photos',
                    'public',
                ) ?? $oldPaths[$pathField];
            }

            $lockedStockIn->update([
                'supplier_id' => $supplier?->id,
                'supplier_name' => $supplier?->name ?? $data['supplier_name'],
                'supplier_contact' => $supplier?->phone ?? $data['supplier_contact'] ?? null,
                'invoice_number' => $data['invoice_number'],
                'received_at' => $data['received_at'],
                'notes' => $data['notes'] ?? null,
                ...$filePaths,
            ]);

            return [$oldPaths, $filePaths];
        });

        foreach ($oldPaths as $pathField => $oldPath) {
            if ($oldPath !== null && $oldPath !== $newPaths[$pathField]) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        return redirect()->route('stock-in.index')->with('success', 'Delivery updated successfully.');
    }
}
