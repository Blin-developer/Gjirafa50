<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** Display cart page */
    public function index()
    {
        $cart     = session('cart', []);
        $items    = [];

        foreach ($cart as $cartKey => $qty) {
            $parts = explode('_', $cartKey);
            $productId = $parts[0];
            $variantId = $parts[1] ?? null;

            $product = Product::find($productId);
            if (!$product) continue;

            $variant = ($variantId && $variantId !== '0') ? ProductVariant::find($variantId) : null;
            $price   = $product->discounted_price + (float) ($variant?->additional_price ?? 0);

            $items[] = [
                'cart_key' => $cartKey,
                'product'  => $product,
                'variant'  => $variant,
                'qty'      => $qty,
                'subtotal' => round($price * $qty, 2),
                'price'    => round($price, 2),
            ];
        }

        $total = array_sum(array_column($items, 'subtotal'));

        return view('cart.index', compact('items', 'total'));
    }

    /** Add a product to cart (or increase qty), supports variant_id */
    public function add(Request $request, Product $product)
    {
        if (!auth()->check()) {
            return redirect()->route('products.index')
                ->with('info', __('Duhet të kyçesh ose të regjistrohesh për të shtuar produkte në shportë. 🛍️'));
        }

        $variantId = $request->input('variant_id') ?: null;
        $cartKey   = $product->id . ($variantId ? '_' . $variantId : '');
        $qty       = max(1, (int) $request->input('qty', 1));

        $cart = session('cart', []);
        $cart[$cartKey] = ($cart[$cartKey] ?? 0) + $qty;
        session(['cart' => $cart]);

        $count = array_sum($cart);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'cart_count' => $count,
                'message'    => __('":product" u shtua në shportë.', ['product' => $product->name]),
            ]);
        }

        return back()->with('success', __('":product" u shtua në shportë.', ['product' => $product->name]));
    }

    /** Update quantity of a specific item */
    public function update(Request $request, Product $product)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('info', __('Duhet të kyçesh për të ndryshuar sasinë në shportë.'));
        }

        $request->validate(['qty' => 'required|integer|min:1|max:99']);

        $variantId = $request->input('variant_id') ?: null;
        $cartKey   = $product->id . ($variantId ? '_' . $variantId : '');

        $cart = session('cart', []);
        if (isset($cart[$cartKey])) {
            $cart[$cartKey] = $request->qty;
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')->with('success', __('Sasia u përditësua.'));
    }

    /** Remove one product (with optional variant) from cart */
    public function destroy(Request $request, Product $product)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('info', __('Duhet të kyçesh për të menaxhuar shportën.'));
        }

        $variantId = $request->input('variant_id') ?: null;
        $cartKey   = $product->id . ($variantId ? '_' . $variantId : '');

        $cart = session('cart', []);
        unset($cart[$cartKey]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')
            ->with('success', __('":product" u hoq nga shporta.', ['product' => $product->name]));
    }

    /** Empty the entire cart */
    public function clear()
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('info', __('Duhet të kyçesh për të menaxhuar shportën.'));
        }

        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', __('Shporta u zbraz.'));
    }
}

