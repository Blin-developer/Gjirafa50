<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // ═══════════════════════════════════════════
    //  CUSTOMER ROUTES
    // ═══════════════════════════════════════════

    /**
     * Display the customer's orders.
     */
    public function myOrders()
    {
        $orders = auth()->user()->orders()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Display a single order's details (customer).
     */
    public function show(Order $order)
    {
        // Only allow the order owner to view
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items');

        return view('orders.show', compact('order'));
    }

    /**
     * Download the PDF invoice (customer).
     */
    public function downloadInvoice(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $invoiceService = app(InvoiceService::class);

        // Generate PDF if it doesn't exist
        if (!$invoiceService->exists($order)) {
            $invoiceService->generate($order);
        }

        $fullPath = $invoiceService->getFullPath($order);

        return response()->download($fullPath, $order->invoice_number . '.pdf');
    }

    // ═══════════════════════════════════════════
    //  ADMIN ROUTES
    // ═══════════════════════════════════════════

    /**
     * Display all orders (admin).
     */
    public function adminIndex(Request $request)
    {
        $query = Order::with('items')->orderBy('created_at', 'desc');

        // Filter by order status
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment')) {
            $query->where('payment_status', $request->payment);
        }

        // Search by invoice number, name, or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display a single order (admin).
     */
    public function adminShow(Order $order)
    {
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status (admin).
     */
    public function adminUpdateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update([
            'order_status' => $request->order_status,
        ]);

        // Regenerate invoice PDF with updated status
        $invoiceService = app(InvoiceService::class);
        $invoiceService->regenerate($order);

        return back()->with('success', __('Statusi i porosisë u përditësua me sukses.'));
    }

    /**
     * Download invoice (admin).
     */
    public function adminDownloadInvoice(Order $order)
    {
        $invoiceService = app(InvoiceService::class);

        if (!$invoiceService->exists($order)) {
            $invoiceService->generate($order);
        }

        $fullPath = $invoiceService->getFullPath($order);

        return response()->download($fullPath, $order->invoice_number . '.pdf');
    }

    /**
     * Resend the confirmation email to the customer (admin).
     */
    public function adminResendEmail(Order $order)
    {
        try {
            Mail::to($order->email)->send(new OrderConfirmationMail($order));
            return back()->with('success', __('Email-i u ridërgua me sukses te :email', ['email' => $order->email]));
        } catch (\Exception $e) {
            return back()->with('error', __('Dërgimi i email-it dështoi: :message', ['message' => $e->getMessage()]));
        }
    }

    /**
     * Delete an order (admin).
     */
    public function adminDestroy(Order $order)
    {
        // First delete invoice PDF if it exists
        $invoiceService = app(InvoiceService::class);
        if ($invoiceService->exists($order)) {
            Storage::disk('local')->delete($order->getInvoicePath());
        }

        // Delete the order (cascades to order items)
        $order->delete();

        return back()->with('success', __('Porosia u fshi me sukses.'));
    }
}
