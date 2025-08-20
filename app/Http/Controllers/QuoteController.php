<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class QuoteController extends Controller
{
    /**
     * Display a listing of quotes.
     */
    public function index(Request $request): View
    {
        $query = Quote::query();

        // Filter by status if provided
        if ($request->has('status') && $request->status !== '') {
            $query->byStatus($request->status);
        }

        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->byDateRange($request->start_date, $request->end_date);
        }

        // Search functionality
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('quote_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $quotes = $query->with('creator')
                       ->orderBy('created_at', 'desc')
                       ->paginate(15);

        $statuses = ['draft', 'sent', 'accepted', 'rejected', 'expired'];

        return view('quotes.index', compact('quotes', 'statuses'));
    }

    /**
     * Show the form for creating a new quote.
     */
    public function create(): View
    {
        return view('quotes.create');
    }

    /**
     * Store a newly created quote in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:500',
            'description' => 'required|string|max:1000',
            'amount' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'valid_until' => 'required|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $request->all();
        
        // Calculate total amount
        $amount = (float) $request->amount;
        $taxAmount = (float) ($request->tax_amount ?? 0);
        $data['total_amount'] = $amount + $taxAmount;
        $data['created_by'] = Auth::id();
        $data['status'] = 'draft';

        $quote = Quote::create($data);

        return redirect()->route('quotes.show', $quote)
                       ->with('success', 'Quote created successfully!');
    }

    /**
     * Display the specified quote.
     */
    public function show(Quote $quote): View
    {
        $quote->load('creator');
        return view('quotes.show', compact('quote'));
    }

    /**
     * Show the form for editing the specified quote.
     */
    public function edit(Quote $quote): View
    {
        // Only allow editing of draft quotes
        if ($quote->status !== 'draft') {
            return redirect()->route('quotes.show', $quote)
                           ->with('error', 'Only draft quotes can be edited.');
        }

        return view('quotes.edit', compact('quote'));
    }

    /**
     * Update the specified quote in storage.
     */
    public function update(Request $request, Quote $quote): RedirectResponse
    {
        // Only allow updating of draft quotes
        if ($quote->status !== 'draft') {
            return redirect()->route('quotes.show', $quote)
                           ->with('error', 'Only draft quotes can be updated.');
        }

        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:500',
            'description' => 'required|string|max:1000',
            'amount' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'valid_until' => 'required|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $request->all();
        
        // Calculate total amount
        $amount = (float) $request->amount;
        $taxAmount = (float) ($request->tax_amount ?? 0);
        $data['total_amount'] = $amount + $taxAmount;

        $quote->update($data);

        return redirect()->route('quotes.show', $quote)
                       ->with('success', 'Quote updated successfully!');
    }

    /**
     * Remove the specified quote from storage.
     */
    public function destroy(Quote $quote): RedirectResponse
    {
        $quote->delete();

        return redirect()->route('quotes.index')
                       ->with('success', 'Quote deleted successfully!');
    }

    /**
     * Update quote status
     */
    public function updateStatus(Request $request, Quote $quote): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:draft,sent,accepted,rejected,expired'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $quote->update(['status' => $request->status]);

        return redirect()->route('quotes.show', $quote)
                       ->with('success', 'Quote status updated successfully!');
    }

    /**
     * Duplicate an existing quote
     */
    public function duplicate(Quote $quote): RedirectResponse
    {
        $newQuote = $quote->replicate();
        $newQuote->quote_number = null; // Will be auto-generated
        $newQuote->status = 'draft';
        $newQuote->created_by = Auth::id();
        $newQuote->save();

        return redirect()->route('quotes.edit', $newQuote)
                       ->with('success', 'Quote duplicated successfully!');
    }

    /**
     * Export quote as PDF (placeholder for future implementation)
     */
    public function exportPdf(Quote $quote)
    {
        // This would typically generate a PDF using a library like DomPDF or wkhtmltopdf
        // For now, we'll just redirect back with a message
        return redirect()->route('quotes.show', $quote)
                       ->with('info', 'PDF export functionality will be implemented soon.');
    }
}