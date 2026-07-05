<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\InvoiceService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmimi i Porosisë — ' . $this->order->invoice_number,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
            with: [
                'order' => $this->order,
                'downloadUrl' => route('orders.invoice', $this->order),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        $invoiceService = app(InvoiceService::class);

        // Generate PDF if it doesn't exist yet
        if (!$invoiceService->exists($this->order)) {
            $invoiceService->generate($this->order);
        }

        return [
            Attachment::fromPath($invoiceService->getFullPath($this->order))
                ->as($this->order->invoice_number . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
