<x-layouts::app :title="__('My Cafe Orders')">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-8 p-6">
        @if (session('status'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
            <section>
                <div class="mb-4 flex items-center justify-between">
                    <h1 class="text-2xl font-bold">My Orders</h1>
                    <a href="{{ route('home') }}" class="text-sm font-semibold text-amber-700 hover:underline">Browse menu</a>
                </div>

                @forelse ($orders as $order)
                    <article class="mb-4 rounded-xl border border-stone-200 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-bold">{{ $order->order_number }}</p>
                                <p class="mt-1 text-sm text-stone-500">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                            @if ($order->status === \App\Models\Order::PAYMENT_PENDING)
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">Payment pending</span>
                            @else
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">Payment done · Preparing</span>
                            @endif
                        </div>
                        <div class="mt-4 space-y-2 border-t border-stone-100 pt-4">
                            @foreach ($order->items as $item)
                                <div class="flex justify-between text-sm">
                                    <span>{{ $item->quantity }} × {{ $item->name }}</span>
                                    <span>RM {{ number_format($item->subtotal, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-4 text-right font-bold">Total: RM {{ number_format($order->total, 2) }}</p>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-stone-300 p-8 text-center text-stone-500">
                        No orders yet.
                    </div>
                @endforelse
            </section>

            <aside class="h-fit rounded-xl border border-stone-200 p-5">
                <h2 class="text-lg font-bold">Current Order</h2>

                @if ($cart === [])
                    <p class="mt-4 text-sm text-stone-500">Your order is empty.</p>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach ($cart as $item)
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <div>
                                    <p class="font-semibold">{{ $item['name'] }}</p>
                                    <p class="text-stone-500">RM {{ number_format($item['price'], 2) }}</p>
                                </div>
                                <form method="POST" action="{{ route('cart.update', $item['id']) }}">
                                    @csrf
                                    <input
                                        name="quantity"
                                        type="number"
                                        min="0"
                                        max="20"
                                        value="{{ $item['quantity'] }}"
                                        class="w-16 rounded border border-stone-300 px-2 py-1"
                                    >
                                    <button type="submit" class="mt-1 block w-full rounded border border-stone-300 px-2 py-1 text-xs">Update</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5 flex justify-between border-t border-stone-200 pt-4 font-bold">
                        <span>Total</span>
                        <span>RM {{ number_format($cartTotal, 2) }}</span>
                    </div>
                    <form method="POST" action="{{ route('orders.pay-at-counter') }}" class="mt-5">
                        @csrf
                        <button type="submit" class="w-full rounded-lg bg-amber-700 px-4 py-3 font-bold text-white hover:bg-amber-800">
                            Pay at Counter
                        </button>
                    </form>
                @endif
            </aside>
        </div>
    </div>
</x-layouts::app>
