@extends('layouts.app')

@section('title', 'Invoice Details & Payment Checkout')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <a href="{{ route('resident.invoices.index') }}" class="text-muted text-decoration-none fs-13">
                    <i class="ri-arrow-left-line me-1"></i> Back to Invoices
                </a>
                <h4 class="page-title fw-bold heading-font mt-1 mb-0">Maintenance Invoice #{{ $invoice->invoice_number }}</h4>
            </div>
            <div class="d-flex gap-2">
                @if($invoice->status === 'paid')
                    <a href="{{ route('resident.invoices.receipt', $invoice) }}" target="_blank" class="btn btn-primary btn-sm">
                        <i class="ri-printer-line me-1"></i> Print Official Receipt
                    </a>
                @else
                    <button type="button" class="btn btn-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#payModal">
                        <i class="ri-secure-payment-line me-1"></i> Proceed to Pay Online
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-stat">
            <div class="card-body p-4 p-md-5">

                <!-- Header / Society Info -->
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between border-bottom pb-4 mb-4 gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary text-white p-2.5 rounded-3">
                            <i class="ri-community-fill fs-24"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold heading-font text-dark mb-0">SmartSociety Residential Complex</h4>
                            <small class="text-muted">742 Evergreen Terrace &bull; Association Reg #NY-SOC-89201</small>
                        </div>
                    </div>
                    <div class="text-sm-end">
                        <span class="badge {{ $invoice->status === 'paid' ? 'bg-success text-white' : 'bg-danger text-white' }} text-uppercase px-3 py-1.5 fs-12 mb-1">
                            {{ $invoice->status === 'paid' ? 'Paid & Reconciled' : 'Payment Due' }}
                        </span>
                        <div class="text-muted fs-12">Cycle: <b>{{ $invoice->billing_month }}</b></div>
                    </div>
                </div>

                <!-- Billed To & Dates -->
                <div class="row g-3 mb-4 fs-13">
                    <div class="col-sm-6">
                        <span class="text-muted text-uppercase fs-11 fw-bold">Billed To:</span>
                        <h6 class="fw-bold text-dark mb-1 fs-15">{{ $invoice->user?->name ?? 'Flat Owner / Occupant' }}</h6>
                        <div>Flat {{ $invoice->flat?->flat_number }} ({{ $invoice->flat?->block }})</div>
                        <div class="text-muted">{{ $invoice->user?->phone ?? 'Phone on record' }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <span class="text-muted text-uppercase fs-11 fw-bold">Invoice Details:</span>
                        <div>Invoice Date: <b>{{ $invoice->created_at->format('M d, Y') }}</b></div>
                        <div>Due Date: <b class="text-danger">{{ $invoice->due_date->format('M d, Y') }}</b></div>
                        @if($invoice->paid_at)
                            <div class="text-success">Paid At: <b>{{ $invoice->paid_at->format('M d, Y h:i A') }}</b></div>
                            <div class="text-muted">Ref: <code>{{ $invoice->transaction_reference }}</code></div>
                        @endif
                    </div>
                </div>

                <!-- Itemized Breakdown Table -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle fs-13 mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Charge Description</th>
                                <th>Category / Calculation Basis</th>
                                <th class="text-end" style="width: 140px;">Amount ($)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <b>Base Society Maintenance</b>
                                    <small class="d-block text-muted">Common area lighting, security guard payroll, gardening & janitorial</small>
                                </td>
                                <td>Calculated per {{ $invoice->flat?->square_feet ?? 1200 }} sqft</td>
                                <td class="text-end fw-semibold">${{ number_format($invoice->base_maintenance, 2) }}</td>
                            </tr>
                            <tr>
                                <td>
                                    <b>Water Consumption & Pumping</b>
                                    <small class="d-block text-muted">Water tanker supply and overhead pump filtration electricity</small>
                                </td>
                                <td>Standard Meter Flat Rate</td>
                                <td class="text-end fw-semibold">${{ number_format($invoice->water_charges, 2) }}</td>
                            </tr>
                            <tr>
                                <td>
                                    <b>Security & Gate Automation</b>
                                    <small class="d-block text-muted">24/7 CCTV surveillance, automated boom barriers & guard patrol</small>
                                </td>
                                <td>Fixed Resident Contribution</td>
                                <td class="text-end fw-semibold">${{ number_format($invoice->security_charges, 2) }}</td>
                            </tr>
                            <tr>
                                <td>
                                    <b>Sinking & Major Repair Fund</b>
                                    <small class="d-block text-muted">Long-term structural building maintenance and lift AMC</small>
                                </td>
                                <td>Monthly Reserve Allocation</td>
                                <td class="text-end fw-semibold">${{ number_format($invoice->sinking_fund, 2) }}</td>
                            </tr>
                            @if($invoice->repair_charges > 0)
                                <tr>
                                    <td>
                                        <b>Special Maintenance / Repairs</b>
                                        <small class="d-block text-muted">{{ $invoice->notes }}</small>
                                    </td>
                                    <td>Custom Assessment</td>
                                    <td class="text-end fw-semibold">${{ number_format($invoice->repair_charges, 2) }}</td>
                                </tr>
                            @endif
                            @if($invoice->penalty_amount > 0)
                                <tr class="table-danger bg-opacity-25">
                                    <td>
                                        <b class="text-danger">Overdue Late Payment Surcharge</b>
                                        <small class="d-block text-danger">Applied after {{ $invoice->due_date->format('M d, Y') }} due date</small>
                                    </td>
                                    <td class="text-danger">Late Penalty Rate</td>
                                    <td class="text-end text-danger fw-bold">+${{ number_format($invoice->penalty_amount, 2) }}</td>
                                </tr>
                            @endif
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2" class="text-end fs-14 fw-bold">Total Amount Payable:</th>
                                <th class="text-end fs-16 fw-bold text-primary">${{ number_format($invoice->total_amount, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Footer Notes & Pay CTA -->
                <div class="p-3 bg-light rounded-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div class="fs-12 text-muted">
                        <i class="ri-information-line text-primary me-1"></i> Digital receipts generated automatically upon payment confirmation.
                    </div>
                    @if($invoice->status !== 'paid')
                        <button type="button" class="btn btn-danger fw-semibold px-4 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#payModal">
                            <i class="ri-secure-payment-line me-1"></i> Pay ${{ number_format($invoice->total_amount, 2) }}
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Simulated Digital Payment Modal -->
<div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold text-white"><i class="ri-shield-check-fill me-1"></i> SmartSociety Secure Checkout Simulator</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('resident.invoices.pay', $invoice) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="text-center mb-3">
                        <span class="text-muted fs-12 text-uppercase fw-bold">Amount to Pay</span>
                        <h2 class="fw-bold text-primary heading-font mb-0">${{ number_format($invoice->total_amount, 2) }}</h2>
                        <small class="text-muted">Invoice: {{ $invoice->invoice_number }} &bull; Flat {{ $invoice->flat?->flat_number }}</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Choose Payment Channel</label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="payMethodCard" value="card" checked>
                                <label class="btn btn-outline-primary w-100 py-2 fs-12 text-center" for="payMethodCard">
                                    <i class="ri-bank-card-line fs-18 d-block mb-1"></i> Card
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="payMethodUpi" value="upi">
                                <label class="btn btn-outline-primary w-100 py-2 fs-12 text-center" for="payMethodUpi">
                                    <i class="ri-qr-code-line fs-18 d-block mb-1"></i> Instant UPI
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="payMethodNet" value="netbanking">
                                <label class="btn btn-outline-primary w-100 py-2 fs-12 text-center" for="payMethodNet">
                                    <i class="ri-bank-line fs-18 d-block mb-1"></i> Net Banking
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <label class="form-label fs-12 fw-semibold mb-1">Demo Card Number (Mock Gateway)</label>
                        <input type="text" class="form-control form-control-sm mb-2" value="4242 &bull;&bull;&bull;&bull; &bull;&bull;&bull;&bull; 4242" readonly>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="text" class="form-control form-control-sm" value="MM/YY: 12/28" readonly>
                            </div>
                            <div class="col-6">
                                <input type="text" class="form-control form-control-sm" value="CVV: 888" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="form-check fs-12 text-muted">
                        <input class="form-check-input" type="checkbox" id="terms" checked required>
                        <label class="form-check-label" for="terms">
                            I agree to authorize maintenance fee deduction and accept society payment terms.
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">
                        <i class="ri-lock-line me-1"></i> Complete Simulated Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
