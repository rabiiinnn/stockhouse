<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailInvoiceRequest;
use App\Mail\InvoiceEmail;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class InvoiceController extends Controller
{
    public function download(Sale $sale): Response
    {
        $this->authorize('view', $sale);
        $invoice = $this->invoiceData($sale);

        return Pdf::loadView('invoices.pdf', compact('invoice'))
            ->download($sale->invoice_number.'.pdf');
    }

    public function email(EmailInvoiceRequest $request, Sale $sale): RedirectResponse
    {
        $sale->loadMissing('customer');

        if (! $sale->customer?->email) {
            throw ValidationException::withMessages(['customer' => 'Add an email address to this customer before sending the invoice.']);
        }

        Mail::to($sale->customer->email)->queue(new InvoiceEmail($this->invoiceData($sale)));

        return back()->with('status', 'Invoice email queued for '.$sale->customer->email.'.');
    }

    /**
     * @return array<string, mixed>
     */
    private function invoiceData(Sale $sale): array
    {
        $sale->load(['items.product', 'customer', 'user']);

        return [
            'company_name' => auth()->user()->company->name,
            'invoice_number' => $sale->invoice_number,
            'date' => $sale->sold_at->format('F j, Y g:i A'),
            'customer_name' => $sale->customer?->name ?? 'Walk-in customer',
            'customer_email' => $sale->customer?->email,
            'items' => $sale->items->map(fn ($item): array => [
                'product_name' => $item->product->name,
                'sku' => $item->product->sku,
                'quantity' => $item->quantity,
                'unit_price_minor' => $item->unit_price_minor,
                'line_total_minor' => $item->line_total_minor,
            ])->all(),
            'subtotal_minor' => $sale->subtotal_minor,
            'total_minor' => $sale->total_minor,
            'created_by' => $sale->user->name,
        ];
    }
}
