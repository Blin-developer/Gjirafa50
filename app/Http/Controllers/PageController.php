<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Handles all static informational pages (FAQ, Legal, etc.)
 */
class PageController extends Controller
{
    // ── FAQ pages ──────────────────────────────────────────────────────────

    public function about(): \Illuminate\View\View
    {
        return view('pages.about');
    }

    public function payments(): \Illuminate\View\View
    {
        return view('pages.payments');
    }

    public function technical(): \Illuminate\View\View
    {
        return view('pages.technical');
    }

    public function transport(): \Illuminate\View\View
    {
        return view('pages.transport');
    }

    public function ordersFaq(): \Illuminate\View\View
    {
        return view('pages.orders-faq');
    }

    // ── Legal pages ─────────────────────────────────────────────────────────

    public function terms(): \Illuminate\View\View
    {
        return view('pages.terms');
    }

    public function bestPrice(): \Illuminate\View\View
    {
        return view('pages.best-price');
    }

    public function privacy(): \Illuminate\View\View
    {
        return view('pages.privacy');
    }

    // ── Profile page ─────────────────────────────────────────────────────────

    public function profile(): \Illuminate\View\View
    {
        return view('profile.show');
    }
}
