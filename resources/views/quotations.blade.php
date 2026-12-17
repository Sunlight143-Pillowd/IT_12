<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ __('Quotations') }}</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('quotation.create') }}" class="rounded bg-green-700 px-3 py-2 text-sm font-semibold text-white hover:bg-green-800">Create Quotation</a>
                <a href="{{ route('dashboard') }}" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600">Back to Dashboard</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <ul class="mb-6 list-disc rounded border border-red-200 bg-red-50 px-4 py-3 pl-8 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm" aria-labelledby="quotation-list-heading">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h3 id="quotation-list-heading" class="text-xl font-bold text-gray-900">Quotation List</h3>
                        <p class="mt-1 text-sm text-gray-500">Search quotations by customer, contact, creator, notes, or quotation number.</p>
                    </div>
                    <form method="GET" action="{{ route('quotation.index') }}" class="flex w-full gap-2 sm:w-auto">
                        <label for="quotation-search" class="sr-only">Search quotations</label>
                        <input id="quotation-search" type="search" name="search" value="{{ $search }}" placeholder="Search quotations" class="min-w-0 flex-1 rounded border border-gray-300 px-3 py-2 text-sm sm:w-72">
                        <button type="submit" class="rounded border border-green-700 bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Search</button>
                        @if ($search !== '')
                            <a href="{{ route('quotation.index') }}" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-gray-500">Clear</a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-gray-700">
                        <thead class="bg-gray-50 text-xs uppercase tracking-[0.15em] text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Quote #</th>
                                <th class="px-4 py-3">Created</th>
                                <th class="px-4 py-3">Customer</th>
                                <th class="px-4 py-3">Contact</th>
                                <th class="px-4 py-3">Prepared By</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Items</th>
                                <th class="px-4 py-3">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quotations as $quotation)
                                @php($quotationVat = \App\Support\PhilippineVat::breakdown((float) $quotation->total_amount))
                                <tr class="border-t border-gray-200">
                                    <td class="whitespace-nowrap px-4 py-3 font-semibold text-gray-900">#{{ $quotation->id }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $quotation->created_at->format('M j, Y') }}</td>
                                    <td class="px-4 py-3 font-semibold text-gray-900">{{ $quotation->customer_name ?: 'Customer not recorded' }}</td>
                                    <td class="px-4 py-3">{{ $quotation->customer_contact ?: 'N/A' }}</td>
                                    <td class="px-4 py-3">{{ $quotation->employee?->name ?: 'Not recorded' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 font-bold text-green-700">
                                        ₱{{ number_format($quotationVat['total'], 2) }}
                                        <span class="block text-xs font-normal text-gray-500">VAT included · ₱{{ number_format($quotationVat['vat'], 2) }}</span>
                                    </td>
                                    <td class="px-4 py-3">{{ $quotation->items_count }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('quotation.show', $quotation) }}" class="rounded border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:border-green-600 hover:text-green-700">View</a>
                                            <a href="{{ route('quotation.builds', $quotation) }}" class="rounded border border-green-200 bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 hover:border-green-600 hover:text-green-800">Build PC</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                        {{ $search !== '' ? 'No quotations match your search.' : 'No quotations yet.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $quotations->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
