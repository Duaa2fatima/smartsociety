@extends('layouts.app')

@section('title', 'My Maintenance Bills & Invoices')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <h4 class="page-title fw-bold heading-font mb-1">Maintenance Invoicing & Dues</h4>
                <p class="text-muted fs-13 mb-0">Flat {{ $flat?->flat_number ?? 'A-402' }} maintenance charges, water fees, and historical payment receipts.</p>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-12 fw-bold text-uppercase text-danger">Total Outstanding Balance</span>
                    <h3 class="fw-bold heading-font text-danger my-1">${{ number_format($totalDue, 2) }}</h3>
                    <small class="text-muted">Unpaid maintenance bills</small>
                </div>
                <div class="p-3 bg-danger-subtle text-danger rounded-circle">
                    <i class="ri-error-warning-line fs-24"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-stat bg-white h-100">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-12 fw-bold text-uppercase text-success">Total Settled Payments</span>
                    <h3 class="fw-bold heading-font text-success my-1">${{ number_format($totalPaid, 2) }}</h3>
                    <small class="text-success"><i class="ri-checkbox-circle-line"></i> Reconciled society records</small>
                </div>
                <div class="p-3 bg-success-subtle text-success rounded-circle">
                    <i class="ri-shield-check-line fs-24"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Invoices Table -->
<div class="card card-stat">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="card-title mb-0 fw-bold fs-15"><i class="ri-file-list-3-line me-1 text-primary"></i> Invoice History</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr>
                        <th>Invoice #</th>
                        <th>Billing Cycle</th>
                        <th>Breakdown (Base + Water + Security)</th>
                        <th>Late Fee</th>
                        <th>Total Payable</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="fw-bold text-dark">{{ $inv->invoice_number }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $inv->billing_month }}</span></td>
                            <td>
                                <small class="text-muted">${{ $inv->base_maintenance }} + ${{ $inv->water_charges }} + ${{ $inv->security_charges }} + ${{ $inv->sinking_fund }}</small>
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
                                <a href="{{ route('resident.invoices.show', $inv) }}" class="btn btn-sm btn-outline-primary py-1 px-2.5 fs-12">
                                    <i class="ri-eye-line me-1"></i> View Bill
                                </a>
                                @if($inv->status === 'paid')
                                    <a href="{{ route('resident.invoices.receipt', $inv) }}" target="_blank" class="btn btn-sm btn-light py-1 px-2 fs-12 text-primary">
                                        <i class="ri-printer-line"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No maintenance invoices recorded for your flat.</td>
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
@endsection
