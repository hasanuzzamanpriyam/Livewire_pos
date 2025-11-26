<div>
    <div class="p-6 space-y-6">
        {{-- Sale Summary --}}
        <div class="grid grid-cols-2 gap-4 bg-zinc-50 dark:bg-zinc-800 p-4 rounded-lg">
            <div>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Sale ID</p>
                <p class="text-lg font-bold text-zinc-900 dark:text-white">#{{ $sale->id }}</p>
            </div>
            <div>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Date</p>
                <p class="text-lg font-bold text-zinc-900 dark:text-white">{{ $sale->created_at->format('M d, Y H:i') }}
                </p>
            </div>
            <div>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Customer</p>
                <p class="text-lg font-bold text-zinc-900 dark:text-white">
                    {{ $sale->customer->name ?? 'Walk-in Customer' }}</p>
            </div>
            <div>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Payment Method</p>
                <p class="text-lg font-bold text-zinc-900 dark:text-white">{{ $sale->paymentMethod->name ?? 'N/A' }}</p>
            </div>
        </div>

        {{-- Items Table --}}
        <div>
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-3">Items Purchased</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-zinc-100 dark:bg-zinc-700">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-zinc-700 dark:text-zinc-300">Item
                            </th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-zinc-700 dark:text-zinc-300">SKU
                            </th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-zinc-700 dark:text-zinc-300">Qty
                            </th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                                Price</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                                Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @foreach ($sale->salesItems as $item)
                            <tr>
                                <td class="px-4 py-3 text-sm text-zinc-900 dark:text-white">{{ $item->item->name }}</td>
                                <td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">{{ $item->item->sku }}
                                </td>
                                <td class="px-4 py-3 text-sm text-zinc-900 dark:text-white text-right">
                                    {{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-sm text-zinc-900 dark:text-white text-right">
                                    ${{ number_format($item->price, 2) }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-zinc-900 dark:text-white text-right">
                                    ${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Totals --}}
        <div class="border-t border-zinc-200 dark:border-zinc-700 pt-4">
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Subtotal</span>
                    <span
                        class="font-semibold text-zinc-900 dark:text-white">${{ number_format($sale->total + $sale->discount - $sale->total * 0.15, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Tax (15%)</span>
                    <span
                        class="font-semibold text-zinc-900 dark:text-white">${{ number_format($sale->total * 0.15, 2) }}</span>
                </div>
                @if ($sale->discount > 0)
                    <div class="flex justify-between text-red-600">
                        <span class="text-sm">Discount</span>
                        <span class="font-semibold">-${{ number_format($sale->discount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-lg font-bold border-t border-zinc-200 dark:border-zinc-700 pt-2">
                    <span class="text-zinc-900 dark:text-white">Total</span>
                    <span class="text-indigo-600 dark:text-indigo-400">${{ number_format($sale->total, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Amount Paid</span>
                    <span
                        class="font-semibold text-emerald-600 dark:text-emerald-400">${{ number_format($sale->paid_amount, 2) }}</span>
                </div>
                @if ($sale->paid_amount > $sale->total)
                    <div class="flex justify-between">
                        <span class="text-sm text-zinc-600 dark:text-zinc-400">Change Given</span>
                        <span
                            class="font-semibold text-zinc-900 dark:text-white">${{ number_format($sale->paid_amount - $sale->total, 2) }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
