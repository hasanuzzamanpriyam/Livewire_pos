<div class="flex h-screen bg-zinc-50 dark:bg-zinc-900 overflow-hidden">
    {{-- Left Panel: Products --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        {{-- Header --}}
        <div class="bg-white dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700 px-6 py-4">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Point of Sale</h1>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Select products to add to cart</p>
                </div>
            </div>

            {{-- Search --}}
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-zinc-400" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live="search" type="text" placeholder="Search products..."
                    class="w-full pl-10 pr-4 py-2.5 bg-zinc-100 dark:bg-zinc-700 border border-zinc-300 dark:border-zinc-600 rounded-lg text-zinc-900 dark:text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="flex-1 overflow-y-auto p-6">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @forelse ($this->filteredItems as $item)
                    @php
                        $inventory = $item->inventory;
                        $stock = $inventory ? $inventory->quantity : 0;
                        $isOutOfStock = $stock <= 0;
                    @endphp

                    <div
                        class="bg-white dark:bg-zinc-800 rounded-lg border border-zinc-200 dark:border-zinc-700 overflow-hidden hover:shadow-lg transition-shadow">
                        {{-- Image --}}
                        <div class="aspect-square bg-zinc-100 dark:bg-zinc-700 relative">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-12 h-12 text-zinc-300 dark:text-zinc-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            @endif

                            {{-- Stock Badge --}}
                            @if ($isOutOfStock)
                                <span
                                    class="absolute top-2 right-2 px-2 py-1 bg-red-500 text-white text-xs font-bold rounded">Out
                                    of Stock</span>
                            @elseif($stock < 10)
                                <span
                                    class="absolute top-2 right-2 px-2 py-1 bg-amber-500 text-white text-xs font-bold rounded">Low:
                                    {{ $stock }}</span>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="p-3">
                            <h3 class="font-semibold text-sm text-zinc-900 dark:text-white truncate"
                                title="{{ $item->name }}">{{ $item->name }}</h3>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">SKU: {{ $item->sku }}</p>
                            <div class="flex items-center justify-between mt-2">
                                <span
                                    class="text-lg font-bold text-zinc-900 dark:text-white">${{ number_format($item->price, 2) }}</span>
                                <button wire:click="addToCart({{ $item->id }})"
                                    class="px-3 py-1.5 {{ $isOutOfStock ? 'bg-zinc-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700' }} text-white text-sm font-semibold rounded transition">
                                    Add
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-zinc-500 dark:text-zinc-400">No products found</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Right Panel: Cart --}}
    <div class="w-96 bg-white dark:bg-zinc-800 border-l border-zinc-200 dark:border-zinc-700 flex flex-col">
        {{-- Cart Header --}}
        <div class="border-b border-zinc-200 dark:border-zinc-700 px-6 py-4">
            <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Current Order</h2>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">{{ count($this->cart) }} items</p>
        </div>

        {{-- Cart Items --}}
        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            @forelse($this->cart as $cartItem)
                <div class="bg-zinc-50 dark:bg-zinc-700 rounded-lg p-3">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1 min-w-0 pr-2">
                            <h4 class="font-semibold text-sm text-zinc-900 dark:text-white truncate">
                                {{ $cartItem['name'] }}</h4>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $cartItem['sku'] }}</p>
                        </div>
                        <button wire:click="removeFromCart({{ $cartItem['id'] }})"
                            class="text-red-500 hover:text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                        </button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <button
                                wire:click="updateQuantity({{ $cartItem['id'] }}, {{ $cartItem['quantity'] - 1 }})"
                                class="w-7 h-7 flex items-center justify-center bg-zinc-200 dark:bg-zinc-600 text-zinc-700 dark:text-white rounded hover:bg-zinc-300 dark:hover:bg-zinc-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4">
                                    </path>
                                </svg>
                            </button>
                            <input type="number" min="1"
                                wire:model.live.debounce.500ms="cart.{{ $cartItem['id'] }}.quantity"
                                class="w-12 text-center bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-600 rounded text-sm font-semibold text-zinc-900 dark:text-white">
                            <button
                                wire:click="updateQuantity({{ $cartItem['id'] }}, {{ $cartItem['quantity'] + 1 }})"
                                class="w-7 h-7 flex items-center justify-center bg-zinc-200 dark:bg-zinc-600 text-zinc-700 dark:text-white rounded hover:bg-zinc-300 dark:hover:bg-zinc-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                        </div>
                        <span
                            class="font-bold text-zinc-900 dark:text-white">${{ number_format($cartItem['price'] * $cartItem['quantity'], 2) }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-zinc-300 dark:text-zinc-600 mb-3" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <p class="text-zinc-500 dark:text-zinc-400">Cart is empty</p>
                </div>
            @endforelse
        </div>

        {{-- Checkout Section --}}
        <div class="border-t border-zinc-200 dark:border-zinc-700 p-6 space-y-4">
            {{-- Customer & Payment --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Customer</label>
                    <select wire:model="customer_id"
                        class="w-full px-3 py-2 bg-zinc-100 dark:bg-zinc-700 border border-zinc-300 dark:border-zinc-600 rounded text-sm text-zinc-900 dark:text-white">
                        <option value="">Guest</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Payment</label>
                    <select wire:model="payment_method_id"
                        class="w-full px-3 py-2 bg-zinc-100 dark:bg-zinc-700 border border-zinc-300 dark:border-zinc-600 rounded text-sm text-zinc-900 dark:text-white">
                        <option value="">Select</option>
                        @foreach ($paymentMethods as $method)
                            <option value="{{ $method->id }}">{{ $method->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Discount --}}
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Discount ($)</label>
                <input type="number" min="0" step="0.01" wire:model.live.blur="discount_amount"
                    placeholder="0.00"
                    class="w-full px-3 py-2 bg-zinc-100 dark:bg-zinc-700 border border-zinc-300 dark:border-zinc-600 rounded text-sm text-zinc-900 dark:text-white">
            </div>

            {{-- Totals --}}
            <div class="space-y-2 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                <div class="flex justify-between text-sm">
                    <span class="text-zinc-600 dark:text-zinc-400">Subtotal</span>
                    <span
                        class="font-semibold text-zinc-900 dark:text-white">${{ number_format($this->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-zinc-600 dark:text-zinc-400">Tax (15%)</span>
                    <span
                        class="font-semibold text-zinc-900 dark:text-white">${{ number_format($this->tax, 2) }}</span>
                </div>
                @if ($this->discount_amount > 0)
                    <div class="flex justify-between text-sm text-red-600">
                        <span>Discount</span>
                        <span class="font-semibold">-${{ number_format($this->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-lg font-bold pt-2 border-t border-zinc-200 dark:border-zinc-700">
                    <span class="text-zinc-900 dark:text-white">Total</span>
                    <span class="text-indigo-600 dark:text-indigo-400">${{ number_format($this->total, 2) }}</span>
                </div>
            </div>

            {{-- Amount Paid --}}
            <div>
                <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Amount Paid
                    ($)</label>
                <input type="number" min="0" step="0.01" wire:model.live.blur="paid_amount"
                    placeholder="0.00"
                    class="w-full px-3 py-2 bg-zinc-100 dark:bg-zinc-700 border border-zinc-300 dark:border-zinc-600 rounded text-sm text-zinc-900 dark:text-white font-semibold">
            </div>

            @if ($this->change > 0)
                <div
                    class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg p-3">
                    <div class="flex justify-between">
                        <span class="text-sm font-semibold text-emerald-700 dark:text-emerald-400">Change Due</span>
                        <span
                            class="text-lg font-bold text-emerald-700 dark:text-emerald-400">${{ number_format($this->change, 2) }}</span>
                    </div>
                </div>
            @endif

            {{-- Complete Sale Button --}}
            <button wire:click="checkout" wire:loading.attr="disabled"
                class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 disabled:bg-zinc-400 text-white font-bold text-lg rounded-lg transition flex items-center justify-center">
                <span wire:loading.remove>Complete Sale</span>
                <span wire:loading>
                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </span>
            </button>
        </div>
    </div>

    {{-- Print Receipt Script --}}
    <script>
        function printReceipt(url) {
            const iframe = document.createElement('iframe');
            iframe.style.display = 'none';
            iframe.src = url;
            iframe.onload = function() {
                setTimeout(() => {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                }, 500);
            };
            document.body.appendChild(iframe);
        }
    </script>
</div>
