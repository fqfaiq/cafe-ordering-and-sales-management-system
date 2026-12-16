<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use App\Notifications\PaymentPendingNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class CafeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'menuItems' => MenuItem::where('is_available', true)->orderBy('category')->orderBy('name')->get(),
        ]);
    }

    public function addToCart(Request $request, MenuItem $menuItem)
    {
        if (! $menuItem->is_available) {
            abort(404);
        }

        $cart = $request->session()->get('cart', []);
        $key = (string) $menuItem->id;
        $cart[$key] = ($cart[$key] ?? 0) + 1;
        $request->session()->put('cart', $cart);

        if (! $request->user()) {
            return redirect()->route('login')->with('status', __('Log in or register with your phone number to place your order.'));
        }

        return redirect()->route('home')->with('status', __('Item added to your order.'));
    }

    public function dashboard(Request $request)
    {
        $cart = $this->cartItems($request);

        return view('dashboard', [
            'cart' => $cart,
            'cartTotal' => collect($cart)->sum(fn (array $item) => $item['subtotal']),
            'orders' => $request->user()->orders()->with('items')->latest()->get(),
        ]);
    }

    public function updateCart(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        $cart = $request->session()->get('cart', []);
        $key = (string) $menuItem->id;

        if ($validated['quantity'] === 0) {
            unset($cart[$key]);
        } else {
            $cart[$key] = $validated['quantity'];
        }

        $request->session()->put('cart', $cart);

        return redirect()->route('dashboard');
    }

    public function placeOrder(Request $request)
    {
        $cart = $this->cartItems($request);

        if ($cart === []) {
            return redirect()->route('dashboard')->with('status', __('Your order is empty.'));
        }

        $order = DB::transaction(function () use ($request, $cart) {
            $total = collect($cart)->sum(fn (array $item) => $item['subtotal']);

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'CAF-' . strtoupper(Str::random(7)),
                'status' => Order::PAYMENT_PENDING,
                'total' => $total,
            ]);

            foreach ($cart as $item) {
                $order->items()->create([
                    'menu_item_id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $order;
        });

        $request->session()->forget('cart');
        Notification::send(
            User::where('role', 'cashier')->get(),
            new PaymentPendingNotification($order->load('user')),
        );

        return redirect()->route('dashboard')->with('status', __('Order placed. Please pay at the counter.'));
    }

    private function cartItems(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        if ($cart === []) {
            return [];
        }

        $items = MenuItem::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $result = [];

        foreach ($cart as $id => $quantity) {
            $menuItem = $items->get((int) $id);
            if (! $menuItem || $quantity < 1) {
                continue;
            }

            $result[] = [
                'id' => $menuItem->id,
                'name' => $menuItem->name,
                'price' => (float) $menuItem->price,
                'quantity' => (int) $quantity,
                'subtotal' => (float) $menuItem->price * (int) $quantity,
            ];
        }

        return $result;
    }
}
