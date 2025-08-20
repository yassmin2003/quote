@extends('layouts.app')

@section('title', 'Quotes - Bee Company')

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
                <li class="breadcrumb-item active" aria-current="page">Quotes</li>
            </ol>
        </nav>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <div class="left-header-section">
            <h1 class="page-title">Quotes</h1>
            <span class="total-count">{{ $quotes->total() }} total</span>
        </div>
        <div class="header-actions">
            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload"></i> Import
            </button>
            <a href="{{ route('quotes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> New Quote
            </a>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="filters-container">
        <form method="GET" action="{{ route('quotes.index') }}" class="filters-form">
            <div class="filter-group">
                <label for="search">Search</label>
                <div class="search-input-group">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="search" name="search" placeholder="Search quotes..." 
                           value="{{ request('search') }}" class="form-control">
                </div>
            </div>
            
            <div class="filter-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="filter-group">
                <label for="start_date">From Date</label>
                <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>
            
            <div class="filter-group">
                <label for="end_date">To Date</label>
                <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="{{ route('quotes.index') }}" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>

    <!-- Quotes Table -->
    <div class="table-container">
        @if($quotes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Quote #</th>
                            <th>Customer</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Valid Until</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quotes as $quote)
                            <tr>
                                <td>
                                    <a href="{{ route('quotes.show', $quote) }}" class="quote-number">
                                        {{ $quote->quote_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-name">{{ $quote->customer_name }}</div>
                                        <div class="customer-email">{{ $quote->customer_email }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="description-preview">
                                        {{ Str::limit($quote->description, 50) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="amount">{{ $quote->formatted_total_amount }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $quote->status_badge_class }}">
                                        {{ ucfirst($quote->status) }}
                                    </span>
                                    @if($quote->is_expired)
                                        <i class="bi bi-exclamation-triangle text-warning" title="Expired"></i>
                                    @endif
                                </td>
                                <td>{{ $quote->valid_until->format('M d, Y') }}</td>
                                <td>{{ $quote->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('quotes.show', $quote) }}" class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($quote->status === 'draft')
                                            <a href="{{ route('quotes.edit', $quote) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                        <form method="POST" action="{{ route('quotes.duplicate', $quote) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-info" title="Duplicate">
                                                <i class="bi bi-files"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('quotes.destroy', $quote) }}" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this quote?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                {{ $quotes->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-file-text"></i>
                </div>
                <h3>No quotes found</h3>
                <p>Get started by creating your first quote.</p>
                <a href="{{ route('quotes.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Quote
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import Quotes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('quotes.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="import_file" class="form-label">Choose CSV File</label>
                        <input type="file" class="form-control" id="import_file" name="import_file" 
                               accept=".csv" required>
                        <div class="form-text">
                            Upload a CSV file with columns: customer_name, customer_email, customer_phone, 
                            customer_address, description, amount, tax_amount, valid_until, notes
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="has_header" name="has_header" checked>
                            <label class="form-check-label" for="has_header">
                                File has header row
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Import Quotes</button>
                </div>
            </form>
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
    --success-green: #22c55e;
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

.page-title {
    font-size: 24px;
    font-weight: 600;
    color: var(--bee-black);
    margin: 0;
}

.total-count {
    background-color: #f3f4f6;
    color: #6b7280;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
}

.header-actions {
    display: flex;
    gap: 12px;
}

.filters-container {
    background: white;
    border-bottom: 1px solid var(--bee-light-gray);
    padding: 16px 24px;
}

.filters-form {
    display: flex;
    align-items: end;
    gap: 16px;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 150px;
}

.filter-group label {
    font-size: 12px;
    font-weight: 500;
    color: #374151;
    margin: 0;
}

.search-input-group {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    z-index: 2;
}

.search-input-group input {
    padding-left: 36px;
}

.filter-actions {
    display: flex;
    gap: 8px;
    margin-left: auto;
}

.table-container {
    background: white;
    margin: 0;
    min-height: 400px;
}

.table {
    margin: 0;
}

.table thead th {
    background-color: #f9fafb;
    border-bottom: 2px solid var(--bee-light-gray);
    font-weight: 600;
    color: #374151;
    padding: 12px 16px;
    font-size: 14px;
}

.table tbody td {
    padding: 12px 16px;
    vertical-align: middle;
    border-bottom: 1px solid #f3f4f6;
}

.quote-number {
    color: var(--primary-blue);
    text-decoration: none;
    font-weight: 500;
}

.quote-number:hover {
    text-decoration: underline;
}

.customer-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.customer-name {
    font-weight: 500;
    color: #374151;
}

.customer-email {
    font-size: 12px;
    color: #6b7280;
}

.description-preview {
    color: #6b7280;
    font-size: 14px;
}

.amount {
    font-weight: 600;
    color: #374151;
}

.action-buttons {
    display: flex;
    gap: 4px;
}

.action-buttons .btn {
    padding: 4px 8px;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
    color: #6b7280;
}

.empty-icon {
    font-size: 48px;
    margin-bottom: 16px;
    color: #d1d5db;
}

.empty-state h3 {
    color: #374151;
    margin-bottom: 8px;
}

.pagination-container {
    padding: 16px 24px;
    border-top: 1px solid var(--bee-light-gray);
    background: white;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form when filters change (except search)
    const statusSelect = document.getElementById('status');
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    [statusSelect, startDate, endDate].forEach(element => {
        if (element) {
            element.addEventListener('change', function() {
                this.form.submit();
            });
        }
    });

    // Search with debounce
    const searchInput = document.getElementById('search');
    let searchTimeout;
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.form.submit();
            }, 500);
        });
    }
});
</script>
@endsection