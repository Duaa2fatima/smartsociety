<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $invoice->invoice_number }} | SmartSociety</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .heading-font { font-family: 'Space Grotesk', sans-serif; }
        .receipt-card { max-width: 800px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); padding: 40px; border: 1px solid #e2e8f0; }
        @media print {
            body { background: #fff; }
            .receipt-card { box-shadow: none; border: none; padding: 0; margin: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="receipt-card">
            <!-- Print button -->
            <div class="text-end mb-4 no-print">
                <button onclick="window.print()" class="btn btn-primary btn-sm fw-semibold">
                    🖨️ Print / Save as PDF
                </button>
                <a href="{{ route('resident.invoices.show', $invoice) }}" class="btn btn-outline-secondary btn-sm ms-2">
                    &larr; Return to Portal
                </a>
            </div>

            <!-- Society Header -->
            <div class="d-flex justify-content-between align-items-center border-bottom pb-4 mb-4">
                <div>
                    <h3 class="fw-bold heading-font mb-1 text-primary">SmartSociety</h3>
                    <p class="text-muted fs-13 mb-0">Smart Residential Management Association</p>
                    <small class="text-muted">742 Evergreen Terrace &bull; Reg #NY-SOC-89201</small>
                </div>
                <div class="text-end">
                    <span class="badge bg-success text-white text-uppercase px-3 py-1.5 fs-12 mb-2 d-inline-block">Official Payment Receipt</span>
                    <h5 class="fw-bold text-dark mb-0 heading-font">{{ $invoice->invoice_number }}</h5>
                    <small class="text-muted">Generated: {{ now()->format('M d, Y h:i A') }}</small>
                </div>
            </div>

            <!-- Resident & Transaction Meta -->
            <div class="row g-3 mb-4 fs-13">
                <div class="col-6">
                    <span class="text-muted text-uppercase fw-bold fs-11">Paid By (Resident):</span>
                    <h6 class="fw-bold text-dark mb-1">{{ $invoice->user?->name ?? 'Flat Occupant' }}</h6>
                    <div>Flat Number: <b>{{ $invoice->flat?->flat_number }} ({{ $invoice->flat?->block }})</b></div>
                    <div>Contact: {{ $invoice->user?->phone ?? 'Phone on record' }}</div>
                </div>
                <div class="col-6 text-end">
                    <span class="text-muted text-uppercase fw-bold fs-11">Payment Transaction Details:</span>
                    <div>Payment Method: <b class="text-uppercase">{{ $invoice->payment_method ?? 'Digital Gateway' }}</b></div>
                    <div>Transaction Ref: <code>{{ $invoice->transaction_reference ?? 'TXN-ONLINE' }}</code></div>
                    <div>Payment Timestamp: <b>{{ $invoice->paid_at?->format('M d, Y h:i A') ?? now()->format('M d, Y') }}</b></div>
                </div>
            </div>

            <!-- Itemized Table -->
            <table class="table table-bordered align-middle fs-13 mb-4">
                <thead class="table-light">
                    <tr>
                        <th>Particulars / Maintenance Charges</th>
                        <th class="text-center">Billing Cycle</th>
                        <th class="text-end">Amount ($)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Base Society Facility Maintenance (Lighting, Security, Gardening)</td>
                        <td class="text-center">{{ $invoice->billing_month }}</td>
                        <td class="text-end">${{ number_format($invoice->base_maintenance, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Water Pumping & Supply Infrastructure</td>
                        <td class="text-center">{{ $invoice->billing_month }}</td>
                        <td class="text-end">${{ number_format($invoice->water_charges, 2) }}</td>
                    </tr>
                    <tr>
                        <td>24/7 Security Patrol & Gate Automation System</td>
                        <td class="text-center">{{ $invoice->billing_month }}</td>
                        <td class="text-end">${{ number_format($invoice->security_charges, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Sinking & Structural Reserve Fund</td>
                        <td class="text-center">{{ $invoice->billing_month }}</td>
                        <td class="text-end">${{ number_format($invoice->sinking_fund, 2) }}</td>
                    </tr>
                    @if($invoice->repair_charges > 0)
                        <tr>
                            <td>Special Repair Assessment</td>
                            <td class="text-center">{{ $invoice->billing_month }}</td>
                            <td class="text-end">${{ number_format($invoice->repair_charges, 2) }}</td>
                        </tr>
                    @endif
                    @if($invoice->penalty_amount > 0)
                        <tr>
                            <td>Late Surcharge Fee</td>
                            <td class="text-center">{{ $invoice->billing_month }}</td>
                            <td class="text-end">${{ number_format($invoice->penalty_amount, 2) }}</td>
                        </tr>
                    @endif
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="2" class="text-end fs-14 fw-bold">Total Amount Paid (USD):</th>
                        <th class="text-end fs-16 fw-bold text-success">${{ number_format($invoice->total_amount, 2) }}</th>
                    </tr>
                </tfoot>
            </table>

            <!-- Receipt Footer & Stamp -->
            <div class="row align-items-end pt-4 border-top">
                <div class="col-8 fs-12 text-muted">
                    <p class="mb-1 fw-bold text-dark">Important Notes:</p>
                    <p class="mb-0">This is a computer-generated digital receipt and is legally recognized as proof of payment for society maintenance dues.</p>
                </div>
                <div class="col-4 text-end">
                    <div class="border-bottom border-dark pb-2 mb-1 d-inline-block text-center" style="width: 150px;">
                        <span class="fs-12 fw-bold text-primary">SmartSociety</span>
                    </div>
                    <small class="d-block text-muted fs-11">Authorized Treasurer Signatory</small>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
