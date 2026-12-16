<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->role === 'cashier', 403);

        return view('cashier', [
            'pendingOrders' => Order::where('status', Order::PAYMENT_PENDING)->with(['user', 'items'])->latest()->get(),
            'paidOrders' => Order::where('status', Order::PAYMENT_DONE)->with(['user', 'items'])->latest()->get(),
            'unreadNotifications' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function markPaymentDone(Request $request, Order $order)
    {
        abort_unless($request->user()->role === 'cashier', 403);

        if ($order->status === Order::PAYMENT_PENDING) {
            $order->update(['status' => Order::PAYMENT_DONE]);
        }

        return redirect()->route('cashier.index')->with(
            'status',
            __('Payment completed. The order is now being prepared.')
        );
    }
}
