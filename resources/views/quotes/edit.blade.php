@extends('layouts.app')

@section('title', 'Edit Quote - Bee Company')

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
                <li class="breadcrumb-item">
                    <a href="{{ route('quotes.show', $quote) }}">{{ $quote->quote_number }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <div class="left-header-section">
            <a href="{{ route('quotes.show', $quote) }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="page-title">Edit Quote {{ $quote->quote_number }}</h1>
        </div>
        <div class="header-actions">
            <a href="{{ route('quotes.show', $quote) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>

    <!-- Quote Form -->
    <div class="form-container">
        <form method="POST" action="{{ route('quotes.update', $quote) }}" class="quote-form">
            @csrf
            @method('PUT')
            
            <!-- Customer Information Section -->
            <div class="form-section">
                <div class="section-header">
                    <h3>Customer Information</h3>
                </div>
                <div class="section-content">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="customer_name" class="form-label required">Customer Name</label>
                                <input type="text" 
                                       class="form-control @error('customer_name') is-invalid @enderror" 
                                       id="customer_name" 
                                       name="customer_name" 
                                       value="{{ old('customer_name', $quote->customer_name) }}" 
                                       required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="customer_email" class="form-label required">Email Address</label>
                                <input type="email" 
                                       class="form-control @error('customer_email') is-invalid @enderror" 
                                       id="customer_email" 
                                       name="customer_email" 
                                       value="{{ old('customer_email', $quote->customer_email) }}" 
                                       required>
                                @error('customer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="customer_phone" class="form-label">Phone Number</label>
                                <input type="tel" 
                                       class="form-control @error('customer_phone') is-invalid @enderror" 
                                       id="customer_phone" 
                                       name="customer_phone" 
                                       value="{{ old('customer_phone', $quote->customer_phone) }}">
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="customer_address" class="form-label">Address</label>
                                <textarea class="form-control @error('customer_address') is-invalid @enderror" 
                                          id="customer_address" 
                                          name="customer_address" 
                                          rows="3">{{ old('customer_address', $quote->customer_address) }}</textarea>
                                @error('customer_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quote Details Section -->
            <div class="form-section">
                <div class="section-header">
                    <h3>Quote Details</h3>
                </div>
                <div class="section-content">
                    <div class="form-group">
                        <label for="description" class="form-label required">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4" 
                                  placeholder="Describe the services or products being quoted..."
                                  required>{{ old('description', $quote->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="amount" class="form-label required">Amount ($)</label>
                                <input type="number" 
                                       class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" 
                                       name="amount" 
                                       value="{{ old('amount', $quote->amount) }}" 
                                       step="0.01" 
                                       min="0" 
                                       required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tax_amount" class="form-label">Tax Amount ($)</label>
                                <input type="number" 
                                       class="form-control @error('tax_amount') is-invalid @enderror" 
                                       id="tax_amount" 
                                       name="tax_amount" 
                                       value="{{ old('tax_amount', $quote->tax_amount) }}" 
                                       step="0.01" 
                                       min="0">
                                @error('tax_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="total_amount" class="form-label">Total Amount ($)</label>
                                <input type="number" 
                                       class="form-control" 
                                       id="total_amount" 
                                       readonly 
                                       value="{{ $quote->total_amount }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="valid_until" class="form-label required">Valid Until</label>
                                <input type="date" 
                                       class="form-control @error('valid_until') is-invalid @enderror" 
                                       id="valid_until" 
                                       name="valid_until" 
                                       value="{{ old('valid_until', $quote->valid_until->format('Y-m-d')) }}" 
                                       min="{{ now()->addDay()->format('Y-m-d') }}"
                                       required>
                                @error('valid_until')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" 
                                          name="notes" 
                                          rows="3" 
                                          placeholder="Additional notes or terms...">{{ old('notes', $quote->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Update Quote
                </button>
                <a href="{{ route('quotes.show', $quote) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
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

.page-title {
    font-size: 24px;
    font-weight: 600;
    color: var(--bee-black);
    margin: 0;
}

.form-container {
    background: white;
    margin: 0;
    padding: 0;
}

.form-section {
    border-bottom: 1px solid var(--bee-light-gray);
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
}

.section-content {
    padding: 24px;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    font-weight: 500;
    color: #374151;
    margin-bottom: 6px;
}

.form-label.required::after {
    content: " *";
    color: #dc2626;
}

.form-control {
    border: 1px solid #d1d5db;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 14px;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-control:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-control.is-invalid {
    border-color: #dc2626;
}

.invalid-feedback {
    color: #dc2626;
    font-size: 12px;
    margin-top: 4px;
}

.form-actions {
    padding: 24px;
    background-color: #f9fafb;
    border-top: 1px solid var(--bee-light-gray);
    display: flex;
    gap: 12px;
}

.btn {
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.2s;
}

.btn-primary {
    background-color: var(--primary-blue);
    border-color: var(--primary-blue);
    color: white;
}

.btn-primary:hover {
    background-color: #2563eb;
    border-color: #2563eb;
}

.btn-outline-secondary {
    border-color: #d1d5db;
    color: #374151;
}

.btn-outline-secondary:hover {
    background-color: #f3f4f6;
    border-color: #9ca3af;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate total amount automatically
    const amountInput = document.getElementById('amount');
    const taxAmountInput = document.getElementById('tax_amount');
    const totalAmountInput = document.getElementById('total_amount');
    
    function calculateTotal() {
        const amount = parseFloat(amountInput.value) || 0;
        const taxAmount = parseFloat(taxAmountInput.value) || 0;
        const total = amount + taxAmount;
        totalAmountInput.value = total.toFixed(2);
    }
    
    amountInput.addEventListener('input', calculateTotal);
    taxAmountInput.addEventListener('input', calculateTotal);
    
    // Form validation
    const form = document.querySelector('.quote-form');
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
});
</script>
@endsection