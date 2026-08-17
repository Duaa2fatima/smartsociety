@extends('layouts.app')

@section('title', 'Maintenance Billing Engine & Invoicing')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Maintenance Invoicing & Billing Engine</h4>
                <p class="text-muted fs-13 mb-0">Generate monthly maintenance cycles, calculate penalties, track collection revenues, and record offline payments.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#penaltyModal">
                    <i class="ri-percent-line me-1"></i> Apply Overdue Late Fees
                </button>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#batchBillingModal">
                    <i class="ri-add-circle-line me-1"></i> Generate Monthly Cycle
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Financial Summary Widgets -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <span class="fs-12 fw-bold text-uppercase text-muted">Total Dues Billed</span>
                <h3 class="fw-bold heading-font text-dark my-1">${{ number_format($totalBilled, 2) }}</h3>
                <small class="text-muted">Lifetime invoiced maintenance</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <span class="fs-12 fw-bold text-uppercase text-muted">Total Collected</span>
                <h3 class="fw-bold heading-font text-success my-1">${{ number_format($totalCollected, 2) }}</h3>
                <small class="text-success"><i class="ri-check-line"></i> Reconciled society revenue</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <span class="fs-12 fw-bold text-uppercase text-muted">Outstanding Balance</span>
                <h3 class="fw-bold heading-font text-danger my-1">${{ number_format($totalUnpaid, 2) }}</h3>
                <small class="text-danger">Pending resident payments</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3">
                <span class="fs-12 fw-bold text-uppercase text-muted">Overdue Invoices</span>
                <h3 class="fw-bold heading-font text-warning my-1">{{ $overdueCount }} <small class="fs-13 fw-normal text-muted">bills</small></h3>
                <small class="text-muted">Eligible for penalty calculation</small>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card card-stat mb-3">
    <div class="card-body p-3">
        <form action="{{ route('admin.billing') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="ri-search-line text-muted"></i></span>
                    <input type="search" name="search" class="form-control border-start-0" placeholder="Search by invoice number, flat, or resident..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="month" class="form-select" onchange="this.form.submit()">
                    <option value="">All Billing Months</option>
                    @foreach($availableMonths as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>Cycle: {{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                </select>
            </div>
            <div class="col-md-1">
                @if(request('search') || request('month') || request('status'))
                    <a href="{{ route('admin.billing') }}" class="btn btn-light w-100"><i class="ri-close-line"></i></a>
                @else
                    <button type="submit" class="btn btn-primary w-100"><i class="ri-search-line"></i></button>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Invoices Table -->
<div class="card card-stat">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr>
                        <th>Invoice #</th>
                        <th>Flat & Resident</th>
                        <th>Billing Cycle</th>
                        <th>Base Maint.</th>
                        <th>Utilities / Repairs</th>
                        <th>Penalties</th>
                        <th>Total Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="fw-bold text-dark">{{ $inv->invoice_number }}</td>
                            <td>
                                <div class="fw-semibold text-dark">Flat {{ $inv->flat?->flat_number ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $inv->user?->name ?? 'No Resident' }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $inv->billing_month }}</span></td>
                            <td>${{ number_format($inv->base_maintenance, 2) }}</td>
                            <td>
                                <small class="text-muted">Water: ${{ $inv->water_charges }} | Sec: ${{ $inv->security_charges }}</small>
                            </td>
                            <td>
                                @if($inv->penalty_amount > 0)
                                    <span class="text-danger fw-bold">+${{ number_format($inv->penalty_amount, 2) }}</span>
                                @else
                                    <span class="text-muted">$0.00</span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark fs-14">${{ number_format($inv->total_amount, 2) }}</td>
                            <td>{{ $inv->due_date->format('M d, Y') }}</td>
                            <td>
                                @if($inv->status === 'paid')
                                    <span class="badge badge-soft-success"><i class="ri-checkbox-circle-fill me-1"></i> Paid</span>
                                @elseif($inv->status === 'overdue')
                                    <span class="badge badge-soft-danger"><i class="ri-error-warning-fill me-1"></i> Overdue</span>
                                @else
                                    <span class="badge badge-soft-warning"><i class="ri-time-line me-1"></i> Unpaid</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($inv->status !== 'paid')
                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#payModal{{ $inv->id }}">
                                        <i class="ri-money-dollar-circle-line me-1"></i> Record Pay
                                    </button>
                                @else
                                    <a href="{{ route('resident.invoices.receipt', $inv) }}" target="_blank" class="btn btn-sm btn-light text-primary">
                                        <i class="ri-printer-line me-1"></i> Receipt
                                    </a>
                                @endif
                            </td>
                        </tr>

                        <!-- Record Manual Payment Modal -->
                        @if($inv->status !== 'paid')
                            <div class="modal fade text-start" id="payModal{{ $inv->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold"><i class="ri-wallet-3-line me-1 text-success"></i> Record Payment - {{ $inv->invoice_number }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.billing.payment', $inv) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="p-3 bg-light rounded-3 mb-3 fs-13">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span>Flat:</span> <b>{{ $inv->flat?->flat_number }} ({{ $inv->user?->name }})</b>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <span>Amount Due:</span> <b class="text-success fs-15">${{ number_format($inv->total_amount, 2) }}</b>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fs-13 fw-semibold">Payment Channel <span class="text-danger">*</span></label>
                                                    <select name="payment_method" class="form-select" required>
                                                        <option value="bank_transfer">Bank NEFT / IMPS / Wire</option>
                                                        <option value="cheque">Bank Cheque</option>
                                                        <option value="cash">Direct Cash Deposit</option>
                                                        <option value="pos">Card POS Terminal</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fs-13 fw-semibold">Transaction / Cheque Reference # <span class="text-danger">*</span></label>
                                                    <input type="text" name="transaction_reference" class="form-control" placeholder="e.g. CHQ-984021 or UTR-982014" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fs-13 fw-semibold">Admin Notes</label>
                                                    <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Cheque deposited in Society HDFC Account."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success btn-sm fw-semibold">Record Payment</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif

                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">No maintenance invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($invoices->hasPages())
        <div class="card-footer bg-white border-top p-3">
            {{ $invoices->links() }}
        </div>
    @endif
</div>

<!-- Batch Generate Monthly Invoices Modal -->
<div class="modal fade" id="batchBillingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="ri-bill-line me-1 text-primary"></i> Batch Generate Maintenance Cycle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.billing.generate') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted fs-13 mb-3">This will automatically compute and generate itemized maintenance bills for all residential units.</p>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Billing Month Cycle (YYYY-MM) <span class="text-danger">*</span></label>
                            <input type="text" name="billing_month" class="form-control" value="{{ now()->format('Y-m') }}" placeholder="2026-08" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Due Date <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" class="form-control" value="{{ now()->addDays(15)->toDateString() }}" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Base Maintenance ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="base_maintenance" class="form-control" value="2500.00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Water Charges ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="water_charges" class="form-control" value="400.00" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Security Charges ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="security_charges" class="form-control" value="600.00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-13 fw-semibold">Sinking Fund ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="sinking_fund" class="form-control" value="300.00" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">Generate Invoices For All Flats</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Apply Penalties Modal -->
<div class="modal fade" id="penaltyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold"><i class="ri-percent-line me-1"></i> Apply Overdue Late Fee Penalties</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.billing.penalties') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="fs-13 text-muted">This will scan all invoices where due date has elapsed and apply an automated percentage late fee surcharge.</p>
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Penalty Surcharge Percentage (%)</label>
                        <input type="number" step="0.1" name="penalty_percentage" class="form-control" value="5.0" min="1" max="25" required>
                        <small class="text-muted">Standard society rule: 5% overdue interest.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-semibold">Execute Penalty Run</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
