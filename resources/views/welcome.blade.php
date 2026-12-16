<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Cafe Menu</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-50 text-stone-900">
        <header class="border-b border-stone-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700">The Daily Cafe</p>
                    <h1 class="mt-1 text-2xl font-bold">Menu</h1>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold hover:bg-stone-100">My Orders</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold hover:bg-stone-100">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-amber-700 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-800">Register</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-6 py-10">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    {{ session('status') }}
                </div>
            @endif

            @forelse ($menuItems->groupBy('category') as $category => $items)
                <section class="mb-10">
                    <h2 class="mb-4 text-xl font-bold">{{ $category }}</h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($items as $item)
                            <article class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="font-bold">{{ $item->name }}</h3>
                                        @if ($item->description)
                                            <p class="mt-1 text-sm text-stone-500">{{ $item->description }}</p>
                                        @endif
                                    </div>
                                    <p class="shrink-0 font-bold text-amber-700">RM {{ number_format($item->price, 2) }}</p>
                                </div>
                                <form method="POST" action="{{ route('cart.add', $item) }}" class="mt-5">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-stone-700">
                                        Add to order
                                    </button>
                                </form>
                            </article>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="rounded-xl border border-dashed border-stone-300 p-10 text-center text-stone-500">
                    No menu items are available.
                </div>
            @endforelse
        </main>
    </body>
</html>
