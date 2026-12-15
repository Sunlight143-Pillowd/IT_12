<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">PC Builds for {{ $quotation->customer_name }}</h2>
            <a href="{{ route('quotation.index') }}" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600">Back to Quotations</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="text-lg font-bold text-gray-900">Build PC Records</h3>
                <p class="mt-1 text-sm text-gray-500">Quotation contact: {{ $quotation->customer_contact ?: 'Not provided' }}</p>
            </section>

            <section class="space-y-4">
                @forelse ($builds as $build)
                    <article class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-gray-500">{{ $build->build_number }}</p>
                            <h4 class="mt-1 text-lg font-bold text-gray-900">{{ $build->customer_name ?: 'Customer not recorded' }}</h4>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ ucfirst($build->status) }} · {{ $build->created_at->format('M j, Y') }}
                            </p>
                        </div>
                        <a href="{{ route('buildpc.show', $build) }}" class="inline-flex w-fit items-center rounded border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:border-green-600 hover:text-green-700">View Build</a>
                    </article>
                @empty
                    <p class="rounded-xl border border-dashed border-gray-300 bg-white px-4 py-8 text-center text-sm text-gray-500">No PC build records were found for this customer.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>
