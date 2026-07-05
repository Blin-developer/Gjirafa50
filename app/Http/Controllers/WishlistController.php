<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /** Display wishlist page */
    public function index()
    {
        $ids      = session('wishlist', []);
        $products = Product::whereIn('id', $ids)->get()->keyBy('id');

        // Preserve ordering as added
        $ordered = collect($ids)->map(fn($id) => $products->get($id))->filter();

        return view('wishlist.index', ['products' => $ordered]);
    }

    /** Toggle a product in/out of wishlist */
    public function toggle(Request $request, Product $product)
    {
        // Guest check
        if (!auth()->check()) {
            return redirect()->route('products.index')
                ->with('info', __('Duhet të kyçesh ose të regjistrohesh për të ruajtur produkte në të preferuara. ❤️'));
        }

        $wishlist = session('wishlist', []);

        if (in_array($product->id, $wishlist)) {
            $wishlist = array_values(array_filter($wishlist, fn($id) => $id !== $product->id));
            $added    = false;
        } else {
            $wishlist[] = $product->id;
            $added      = true;
        }

        session(['wishlist' => $wishlist]);

        $msg = $added ? "'{$product->name}' u shtua në të preferuarat." : "'{$product->name}' u hoq nga të preferuarat.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'added'          => $added,
                'wishlist_count' => count($wishlist),
                'message'        => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    /** Remove one item */
    public function destroy(Product $product)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('info', __('Duhet të kyçesh për të menaxhuar listën e preferencave.'));
        }

        $wishlist = session('wishlist', []);
        $wishlist = array_values(array_filter($wishlist, fn($id) => $id !== $product->id));
        session(['wishlist' => $wishlist]);

        return redirect()->route('wishlist.index')
            ->with('success', "'{$product->name}' u hoq nga lista e preferencave.");
    }

    /** Clear entire wishlist */
    public function clear()
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('info', __('Duhet të kyçesh për të menaxhuar listën e preferencave.'));
        }

        session()->forget('wishlist');
        return redirect()->route('wishlist.index')->with('success', __('Lista e preferencave u zbraz.'));
    }
}
