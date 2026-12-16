<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use App\Notifications\PaymentPendingNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CafeOrderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_menu_is_visible_without_login(): void
    {
        MenuItem::create([
            'name' => 'Americano',
            'description' => 'Espresso',
            'price' => 8.50,
            'category' => 'Coffee',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Americano')
            ->assertSee('Add to order');
    }

    public function test_customer_can_place_a_payment_pending_order(): void
    {
        Notification::fake();

        $customer = User::factory()->create(['role' => 'customer', 'phone' => '60122337914']);
        $cashier = User::factory()->create(['role' => 'cashier', 'phone' => '60100000000']);
        $menuItem = MenuItem::create([
            'name' => 'Cappuccino',
            'price' => 10.50,
            'category' => 'Coffee',
        ]);

        $this->actingAs($customer)
            ->post(route('cart.add', $menuItem))
            ->assertRedirect(route('home'));

        $this->post(route('orders.pay-at-counter'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasNoErrors();

        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertSame(Order::PAYMENT_PENDING, $order->status);
        $this->assertSame('10.50', $order->total);
        Notification::assertSentTo($cashier, PaymentPendingNotification::class);
    }

    public function test_cashier_marks_payment_done_and_prepares_the_order(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $cashier = User::factory()->create(['role' => 'cashier']);
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'CAF-TEST',
            'status' => Order::PAYMENT_PENDING,
            'total' => 20.00,
        ]);

        $this->actingAs($cashier)
            ->post(route('cashier.payment-done', $order))
            ->assertRedirect(route('cashier.index'));

        $this->assertSame(Order::PAYMENT_DONE, $order->refresh()->status);
    }
}
