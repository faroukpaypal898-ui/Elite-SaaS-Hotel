<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionInvoice;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $invoices = SubscriptionInvoice::withoutGlobalScopes()
                                       ->with(['hotel', 'subscriptionPlan'])
                                       ->search($request->search)
                                       ->latest()
                                       ->paginate(15);

        // Basic MRR calculation (Sum of last 30 days paid invoices)
        $mrr = SubscriptionInvoice::withoutGlobalScopes()
                                  ->where('status', 'paid')
                                  ->where('invoice_date', '>=', now()->subDays(30))
                                  ->sum('amount') / 100;

        return view('admin.superadmin.billing.index', compact('invoices', 'mrr'));
    }

    public function download($id)
    {
        // Bypass HotelScope since we are in Super Admin
        $invoice = SubscriptionInvoice::withoutGlobalScopes()->findOrFail($id);

        if (!$invoice->pdf_path || !\Illuminate\Support\Facades\Storage::disk('public')->exists($invoice->pdf_path)) {
            return back()->with('error', 'Invoice PDF file not found.');
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download(
            $invoice->pdf_path, 
            "invoice_{$invoice->invoice_number}.pdf"
        );
    }
}
