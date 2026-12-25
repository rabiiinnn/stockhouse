<p>Hello {{ $invoice['customer_name'] }},</p>
<p>Your invoice <strong>{{ $invoice['invoice_number'] }}</strong> from {{ $invoice['company_name'] }} is attached.</p>
<p>Total: {{ number_format($invoice['total_minor']) }} (minor currency units)</p>
<p>Thank you,<br>{{ $invoice['company_name'] }}</p>
