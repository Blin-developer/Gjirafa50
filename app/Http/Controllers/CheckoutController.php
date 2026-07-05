<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    /**
     * Display the checkout form.
     */
    public function showCheckout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('info', __('Shporta juaj është bosh. Shtoni produkte para se të vazhdoni.'));
        }

        $items = [];
        foreach ($cart as $cartKey => $qty) {
            [$productId, $variantId] = explode('_', $cartKey . '_0');
            $product = Product::find($productId);
            if (!$product) continue;

            $variant  = $variantId ? ProductVariant::find($variantId) : null;
            $price    = $product->discounted_price + (float) ($variant?->additional_price ?? 0);

            $items[] = [
                'product'  => $product,
                'variant'  => $variant,
                'qty'      => $qty,
                'subtotal' => round($price * $qty, 2),
                'price'    => round($price, 2),
            ];
        }

        $subtotal = array_sum(array_column($items, 'subtotal'));
        $tax      = round($subtotal * 0.18, 2);
        $total    = round($subtotal + $tax, 2);

        $user = auth()->user();

        return view('checkout.checkout', compact('items', 'subtotal', 'tax', 'total', 'user'));
    }

    /**
     * Process the checkout — validate, create order, generate invoice, send email.
     */
    public function processCheckout(Request $request)
    {
        // Validate customer fields
        $validated = $request->validate([
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'phone'          => 'required|string|max:50',
            'address'        => 'required|string|max:1000',
            'payment_method' => 'required|in:cash,card',
        ], [
            'first_name.required'     => __('Emri është i detyrueshëm.'),
            'last_name.required'      => __('Mbiemri është i detyrueshëm.'),
            'email.required'          => __('Email adresa është e detyrueshme.'),
            'email.email'             => __('Ju lutem shkruani një email të vlefshme.'),
            'phone.required'          => __('Numri i telefonit është i detyrueshëm.'),
            'address.required'        => __('Adresa e dërgesës është e detyrueshme.'),
            'payment_method.required' => __('Mënyra e pagesës është e detyrueshme.'),
            'payment_method.in'       => __('Mënyra e pagesës nuk është e vlefshme.'),
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('info', __('Shporta juaj është bosh.'));
        }

        // Build items and calculate totals

        $orderItems = [];
        $subtotal = 0;

        foreach ($cart as $cartKey => $qty) {
            [$productId, $variantId] = explode('_', $cartKey . '_0');
            $product = Product::find($productId);
            if (!$product) continue;

            $variant      = $variantId ? ProductVariant::find($variantId) : null;
            $unitPrice    = $product->discounted_price + (float) ($variant?->additional_price ?? 0);
            $itemSubtotal = round($unitPrice * $qty, 2);
            $subtotal    += $itemSubtotal;

            $label = $product->name;
            if ($variant?->color)    $label .= ' (🎨 ' . $variant->color . ')';
            if ($variant?->capacity) $label .= ' (💾 ' . $variant->capacity . ')';

            $orderItems[] = [
                'product_id'    => $product->id,
                'product_name'  => $label,
                'product_image' => $product->image_path,
                'quantity'      => $qty,
                'unit_price'    => round($unitPrice, 2),
                'subtotal'      => $itemSubtotal,
            ];
        }

        if (empty($orderItems)) {
            return redirect()->route('cart.index')
                ->with('error', __('Produktet nuk u gjetën.'));
        }

        $tax   = round($subtotal * 0.18, 2);
        $total = round($subtotal + $tax, 2);

        // Create order in a transaction
        $order = DB::transaction(function () use ($validated, $orderItems, $subtotal, $tax, $total) {
            $paymentStatus = $validated['payment_method'] === 'card' ? 'paid' : 'pending';

            $order = Order::create([
                'user_id'        => auth()->id(),
                'first_name'     => $validated['first_name'],
                'last_name'      => $validated['last_name'],
                'email'          => $validated['email'],
                'phone'          => $validated['phone'],
                'address'        => $validated['address'],
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'total'          => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $paymentStatus,
                'order_status'   => 'pending',
            ]);

            // Create order items
            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        // Generate PDF invoice
        $invoiceService = app(InvoiceService::class);
        $invoiceService->generate($order);

        // Send confirmation email
        try {
            Mail::to($order->email)->send(new OrderConfirmationMail($order));
        } catch (\Exception $e) {
            // Log the error but don't fail the checkout
            \Log::error('Failed to send order confirmation email: ' . $e->getMessage());
        }

        // Clear the cart
        session()->forget('cart');

        return redirect()->route('checkout.confirmation', $order)
            ->with('success', __('Porosia u krye me sukses!'));
    }

    /**
     * Display the order confirmation page.
     */
    public function confirmation(Order $order)
    {
        // Only allow the order owner to see this
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items');

        return view('checkout.confirmation', compact('order'));
    }
}
