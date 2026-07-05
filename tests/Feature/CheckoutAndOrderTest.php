<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\InvoiceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutAndOrderTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected User $admin;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Regular User',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        $this->product = Product::create([
            'name' => 'Test Product',
            'badge' => 'NEW',
            'regular_price' => 100.00,
            'discount_percentage' => 10,
        ]); // discounted_price auto boots to 90.00
    }

    public function test_cannot_access_checkout_with_empty_cart(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('checkout'));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('info');
    }

    public function test_can_access_checkout_with_items_in_cart(): void
    {
        // Add to cart
        $this->actingAs($this->user)
            ->post(route('cart.add', $this->product), ['qty' => 2]);

        $response = $this->actingAs($this->user)
            ->get(route('checkout'));

        $response->assertStatus(200);
        $response->assertViewIs('checkout.checkout');
        $response->assertSee('Test Product');
        $response->assertSee('180.00 €'); // 90 * 2
    }

    public function test_checkout_validation(): void
    {
        $this->actingAs($this->user)
            ->post(route('cart.add', $this->product), ['qty' => 1]);

        $response = $this->actingAs($this->user)
            ->post(route('checkout.process'), []);

        $response->assertSessionHasErrors(['first_name', 'last_name', 'email', 'phone', 'address', 'payment_method']);
    }

    public function test_successful_checkout_flow(): void
    {
        Mail::fake();
        Storage::fake('local');

        // Add item to cart
        $this->actingAs($this->user)
            ->post(route('cart.add', $this->product), ['qty' => 2]);

        $checkoutData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+38344123456',
            'address' => '123 Main St, Pristina',
            'payment_method' => 'card',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('checkout.process'), $checkoutData);

        // Verify Order in DB
        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+38344123456',
            'address' => '123 Main St, Pristina',
            'subtotal' => 180.00,
            'tax' => 32.40, // 180 * 0.18
            'total' => 212.40,
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertStringStartsWith('GJ-' . now()->format('Ymd') . '-', $order->invoice_number);

        // Verify OrderItem in DB
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'product_name' => 'Test Product',
            'quantity' => 2,
            'unit_price' => 90.00,
            'subtotal' => 180.00,
        ]);

        // Cart is cleared
        $this->assertNull(session('cart'));

        // Redirect to success confirmation page
        $response->assertRedirect(route('checkout.confirmation', $order));

        // Invoice PDF is generated & stored
        $invoiceService = app(InvoiceService::class);
        $this->assertTrue($invoiceService->exists($order));

        // Email confirmation is sent with attached invoice
        Mail::assertSent(OrderConfirmationMail::class, function ($mail) use ($order) {
            return $mail->hasTo('john@example.com') &&
                   $mail->order->id === $order->id;
        });
    }

    public function test_customer_can_view_their_orders(): void
    {
        $order = Order::create([
            'user_id' => $this->user->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+38344123456',
            'address' => '123 Main St, Pristina',
            'subtotal' => 90.00,
            'tax' => 16.20,
            'total' => 106.20,
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        // Can access list
        $response = $this->actingAs($this->user)
            ->get(route('orders.index'));
        $response->assertStatus(200);
        $response->assertSee($order->invoice_number);

        // Can access show
        $response = $this->actingAs($this->user)
            ->get(route('orders.show', $order));
        $response->assertStatus(200);
        $response->assertSee($order->invoice_number);

        // Cannot view another user's order
        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@test.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($otherUser)
            ->get(route('orders.show', $order));
        $response->assertStatus(403);
    }

    public function test_customer_can_download_invoice(): void
    {
        Storage::fake('local');

        $order = Order::create([
            'user_id' => $this->user->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+38344123456',
            'address' => '123 Main St, Pristina',
            'subtotal' => 90.00,
            'tax' => 16.20,
            'total' => 106.20,
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('orders.invoice', $order));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_view_all_orders(): void
    {
        $order = Order::create([
            'user_id' => $this->user->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+38344123456',
            'address' => '123 St',
            'subtotal' => 90.00,
            'tax' => 16.20,
            'total' => 106.20,
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        // Regular user cannot access admin list
        $response = $this->actingAs($this->user)
            ->get(route('admin.orders.index'));
        $response->assertStatus(403);

        // Admin can access list
        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.index'));
        $response->assertStatus(200);
        $response->assertSee($order->invoice_number);

        // Admin can access detail
        $response = $this->actingAs($this->admin)
            ->get(route('admin.orders.show', $order));
        $response->assertStatus(200);
        $response->assertSee($order->invoice_number);
    }

    public function test_admin_can_update_order_status(): void
    {
        Storage::fake('local');

        $order = Order::create([
            'user_id' => $this->user->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+38344123456',
            'address' => '123 St',
            'subtotal' => 90.00,
            'tax' => 16.20,
            'total' => 106.20,
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->patch(route('admin.orders.updateStatus', $order), [
                'order_status' => 'processing',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => 'processing',
        ]);
    }

    public function test_admin_can_resend_email(): void
    {
        Mail::fake();
        Storage::fake('local');

        $order = Order::create([
            'user_id' => $this->user->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+38344123456',
            'address' => '123 St',
            'subtotal' => 90.00,
            'tax' => 16.20,
            'total' => 106.20,
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.orders.resendEmail', $order));

        $response->assertRedirect();
        Mail::assertSent(OrderConfirmationMail::class, function ($mail) use ($order) {
            return $mail->hasTo('john@example.com') && $mail->order->id === $order->id;
        });
    }
}
