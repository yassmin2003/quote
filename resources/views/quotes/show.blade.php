@extends('layouts.app')

@section('title', 'Quote {{ $quote->quote_number }} - Bee Company')

@section('content')
<div class="main-content">
    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <i class="bi bi-house-door"></i>
                    <a href="{{ route('dashboard') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('quotes.index') }}">Quotes</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $quote->quote_number }}</li>
            </ol>
        </nav>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <div class="left-header-section">
            <a href="{{ route('quotes.index') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div class="title-section">
                <h1 class="page-title">{{ $quote->quote_number }}</h1>
                <span class="badge {{ $quote->status_badge_class }}">
                    {{ ucfirst($quote->status) }}
                </span>
                @if($quote->is_expired)
                    <span class="badge bg-warning">Expired</span>
                @endif
            </div>
        </div>
        <div class="header-actions">
            @if($quote->status === 'draft')
                <a href="{{ route('quotes.edit', $quote) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            @endif
            <form method="POST" action="{{ route('quotes.duplicate', $quote) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-outline-info">
                    <i class="bi bi-files"></i> Duplicate
                </button>
            </form>
            <a href="{{ route('quotes.export-pdf', $quote) }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-gear"></i> Actions
                </button>
                <ul class="dropdown-menu">
                    @if($quote->status === 'draft')
                        <li>
                            <form method="POST" action="{{ route('quotes.update-status', $quote) }}" style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="sent">
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-send"></i> Mark as Sent
                                </button>
                            </form>
                        </li>
                    @endif
                    @if(in_array($quote->status, ['draft', 'sent']))
                        <li>
                            <form method="POST" action="{{ route('quotes.update-status', $quote) }}" style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="accepted">
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-check-circle"></i> Mark as Accepted
                                </button>
                            </form>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('quotes.update-status', $quote) }}" style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-x-circle"></i> Mark as Rejected
                                </button>
                            </form>
                        </li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('quotes.destroy', $quote) }}" 
                              style="display: inline;" 
                              onsubmit="return confirm('Are you sure you want to delete this quote?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-trash"></i> Delete Quote
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quote Details -->
    <div class="quote-details">
        <!-- Customer Information -->
        <div class="detail-section">
            <div class="section-header">
                <h3><i class="bi bi-person"></i> Customer Information</h3>
            </div>
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-item">
                            <label>Name</label>
                            <div class="detail-value">{{ $quote->customer_name }}</div>
                        </div>
                        <div class="detail-item">
                            <label>Email</label>
                            <div class="detail-value">
                                <a href="mailto:{{ $quote->customer_email }}">{{ $quote->customer_email }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        @if($quote->customer_phone)
                            <div class="detail-item">
                                <label>Phone</label>
                                <div class="detail-value">
                                    <a href="tel:{{ $quote->customer_phone }}">{{ $quote->customer_phone }}</a>
                                </div>
                            </div>
                        @endif
                        @if($quote->customer_address)
                            <div class="detail-item">
                                <label>Address</label>
                                <div class="detail-value">{{ $quote->customer_address }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quote Information -->
        <div class="detail-section">
            <div class="section-header">
                <h3><i class="bi bi-file-text"></i> Quote Details</h3>
            </div>
            <div class="section-content">
                <div class="detail-item">
                    <label>Description</label>
                    <div class="detail-value description">{{ $quote->description }}</div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="detail-item">
                            <label>Amount</label>
                            <div class="detail-value amount">{{ $quote->formatted_amount }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <label>Tax Amount</label>
                            <div class="detail-value">${{ number_format($quote->tax_amount, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <label>Total Amount</label>
                            <div class="detail-value total-amount">{{ $quote->formatted_total_amount }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-item">
                            <label>Valid Until</label>
                            <div class="detail-value">
                                {{ $quote->valid_until->format('F j, Y') }}
                                @if($quote->is_expired)
                                    <span class="text-danger">(Expired)</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-item">
                            <label>Created</label>
                            <div class="detail-value">
                                {{ $quote->created_at->format('F j, Y \a\t g:i A') }}
                                @if($quote->creator)
                                    by {{ $quote->creator->name }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($quote->notes)
                    <div class="detail-item">
                        <label>Notes</label>
                        <div class="detail-value notes">{{ $quote->notes }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
:root {
    --bee-yellow: #ffcc00;
    --bee-black: #1a1a1a;
    --bee-light-gray: #e5e7eb;
    --primary-blue: #3b82f6;
}

.main-content {
    margin-left: 280px;
    margin-top: 70px;
    padding: 0;
    min-height: calc(100vh - 70px);
    background-color: #f8fafc;
}

.breadcrumb-container {
    padding: 16px 24px;
    background: #f8fafc;
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
    font-size: 14px;
}

.breadcrumb-item {
    display: flex;
    align-items: center;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    margin: 0 8px;
    color: #6b7280;
}

.breadcrumb-item i {
    margin-right: 4px;
}

.breadcrumb-item a {
    color: #6b7280;
    text-decoration: none;
}

.breadcrumb-item.active {
    color: #374151;
    font-weight: 500;
}

.page-header {
    background: white;
    border-bottom: 1px solid var(--bee-light-gray);
    padding: 16px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.left-header-section {
    display: flex;
    align-items: center;
    gap: 16px;
}

.back-btn {
    background-color: #f3f4f6;
    border: 1px solid #d1d5db;
    padding: 8px 12px;
    border-radius: 6px;
    color: #374151;
    text-decoration: none;
    transition: all 0.2s;
}

.back-btn:hover {
    background-color: #e5e7eb;
    color: #374151;
}

.title-section {
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-title {
    font-size: 24px;
    font-weight: 600;
    color: var(--bee-black);
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 12px;
}

.quote-details {
    background: white;
    margin: 0;
}

.detail-section {
    border-bottom: 1px solid var(--bee-light-gray);
}

.detail-section:last-child {
    border-bottom: none;
}

.section-header {
    background-color: #f9fafb;
    padding: 16px 24px;
    border-bottom: 1px solid var(--bee-light-gray);
}

.section-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section-content {
    padding: 24px;
}

.detail-item {
    margin-bottom: 16px;
}

.detail-item:last-child {
    margin-bottom: 0;
}

.detail-item label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.detail-value {
    color: #374151;
    font-size: 14px;
    line-height: 1.5;
}

.detail-value.description {
    white-space: pre-wrap;
    background-color: #f9fafb;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
}

.detail-value.notes {
    white-space: pre-wrap;
    background-color: #f9fafb;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
}

.detail-value.amount {
    font-size: 18px;
    font-weight: 600;
    color: var(--primary-blue);
}

.detail-value.total-amount {
    font-size: 20px;
    font-weight: 700;
    color: var(--success-green);
}

.detail-value a {
    color: var(--primary-blue);
    text-decoration: none;
}

.detail-value a:hover {
    text-decoration: underline;
}

.btn {
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.2s;
}

.btn-outline-secondary {
    border-color: #d1d5db;
    color: #374151;
}

.btn-outline-secondary:hover {
    background-color: #f3f4f6;
    border-color: #9ca3af;
}

.btn-outline-info {
    border-color: #06b6d4;
    color: #06b6d4;
}

.btn-outline-info:hover {
    background-color: #06b6d4;
    color: white;
}

.btn-outline-success {
    border-color: #22c55e;
    color: #22c55e;
}

.btn-outline-success:hover {
    background-color: #22c55e;
    color: white;
}

.btn-outline-primary {
    border-color: var(--primary-blue);
    color: var(--primary-blue);
}

.btn-outline-primary:hover {
    background-color: var(--primary-blue);
    color: white;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    color: #374151;
    text-decoration: none;
    border: none;
    background: none;
    width: 100%;
}

.dropdown-item:hover {
    background-color: #f3f4f6;
}

.dropdown-item.text-danger {
    color: #dc2626;
}

.dropdown-item.text-danger:hover {
    background-color: #fef2f2;
}
</style>
@endsection