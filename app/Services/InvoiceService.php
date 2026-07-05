<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    /**
     * Generate a PDF invoice for an order and store it.
     *
     * @return string The storage path of the generated PDF
     */
    public function generate(Order $order): string
    {
        $order->load('items');

        $pdf = Pdf::loadView('invoices.invoice', [
            'order' => $order,
            'company' => [
                'name'    => 'Gjirafa50 L.L.C.',
                'address' => 'Rr. Agim Ramadani, Nr. 50, 10000 Prishtinë, Kosovë',
                'phone'   => '+383 44 123 456',
                'email'   => 'info@gjirafa50.com',
                'web'     => 'www.gjirafa50.com',
                'tax_id'  => '811234567',
            ],
        ]);

        $pdf->setPaper('A4', 'portrait');

        $path = $order->getInvoicePath();

        // Ensure the invoices directory exists
        Storage::disk('local')->makeDirectory('invoices');
        Storage::disk('local')->put($path, $pdf->output());

        return $path;
    }

    /**
     * Get the full filesystem path of an invoice PDF.
     */
    public function getFullPath(Order $order): string
    {
        return Storage::disk('local')->path($order->getInvoicePath());
    }

    /**
     * Check if the invoice PDF exists.
     */
    public function exists(Order $order): bool
    {
        return Storage::disk('local')->exists($order->getInvoicePath());
    }

    /**
     * Regenerate the PDF (e.g., after status update).
     */
    public function regenerate(Order $order): string
    {
        // Delete old file if it exists
        if ($this->exists($order)) {
            Storage::disk('local')->delete($order->getInvoicePath());
        }

        return $this->generate($order);
    }
}
