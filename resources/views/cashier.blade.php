<x-layouts::app :title="__('Cashier')">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-6">
        @if (session('status'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Cashier Dashboard</h1>
            <span class="rounded-full bg-amber-100 px-3 py-1 text-sm font-bold text-amber-800">
                {{ $pendingOrders->count() }} payment pending
            </span>
            @if ($unreadNotifications > 0)
                <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-bold text-red-800">
                    {{ $unreadNotifications }} new payment notification{{ $unreadNotifications === 1 ? '' : 's' }}
                </span>
            @endif
        </div>

        <section>
            <h2 class="mb-3 text-lg font-bold">Waiting for Payment</h2>
            @forelse ($pendingOrders as $order)
                <article class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-bold">{{ $order->order_number }}</p>
                            <p class="text-sm text-stone-600">{{ $order->user->phone }} · RM {{ number_format($order->total, 2) }}</p>
                        </div>
                        <form method="POST" action="{{ route('cashier.payment-done', $order) }}">
                            @csrf
                            <button type="submit" class="rounded-lg bg-green-700 px-4 py-2 text-sm font-bold text-white hover:bg-green-800">
                                Payment Done
                            </button>
                        </form>
                    </div>
                    <div class="mt-3 text-sm text-stone-700">
                        @foreach ($order->items as $item)
                            <span class="mr-3">{{ $item->quantity }} × {{ $item->name }}</span>
                        @endforeach
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-dashed p-6 text-center text-stone-500">No pending payments.</p>
            @endforelse
        </section>

        <section>
            <h2 class="mb-3 text-lg font-bold">Paid · Being Prepared</h2>
            @forelse ($paidOrders as $order)
                <article class="mb-3 rounded-xl border border-green-200 bg-green-50 p-4">
                    <p class="font-bold">{{ $order->order_number }}</p>
                    <p class="text-sm text-stone-600">{{ $order->user->phone }} · RM {{ number_format($order->total, 2) }}</p>
                </article>
            @empty
                <p class="text-sm text-stone-500">No orders currently being prepared.</p>
            @endforelse
        </section>
    </div>
</x-layouts::app>
