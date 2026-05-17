<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionInvoice;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BillingService
{
    /**
     * Generate an invoice for a subscription.
     */
    public function generateInvoice(Hotel $hotel, SubscriptionPlan $plan, User $user, $paymentMethod = 'stripe', $transactionId = null)
    {
        $invoiceNumber = $this->generateInvoiceNumber();
        
        // Create the record in DB
        $invoice = SubscriptionInvoice::create([
            'invoice_number'        => $invoiceNumber,
            'hotel_id'              => $hotel->id,
            'user_id'               => $user->id,
            'subscription_plan_id'  => $plan->id,
            'amount'                => (int)($plan->price_monthly * 100), // convert to cents
            'currency'              => 'USD',
            'status'                => 'paid',
            'payment_method'        => $paymentMethod,
            'transaction_id'        => $transactionId,
            'invoice_date'          => now(),
        ]);

        // Generate PDF
        $pdfPath = $this->generatePdf($invoice);
        
        // Update record with PDF path
        $invoice->update(['pdf_path' => $pdfPath]);

        return $invoice;
    }

    /**
     * Generate a unique invoice number.
     */
    private function generateInvoiceNumber()
    {
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(4));
        return "INV-{$date}-{$random}";
    }

    /**
     * Generate the PDF file and store it.
     */
    private function generatePdf(SubscriptionInvoice $invoice)
    {
        $invoice->load(['hotel', 'subscriptionPlan', 'user']);
        
        $pdf = Pdf::loadView('invoices.subscription', [
            'invoice' => $invoice,
            'hotel'   => $invoice->hotel,
            'plan'    => $invoice->subscriptionPlan,
            'user'    => $invoice->user,
        ]);

        $filename = 'invoice_' . $invoice->invoice_number . '.pdf';
        $path = 'invoices/' . $filename;
        
        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }
}
