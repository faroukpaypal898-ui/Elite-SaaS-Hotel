<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    /**
     * Display a listing of the secure payment gateways.
     */
    public function index()
    {
        $gateways = PaymentGateway::all();
        return view('admin.payment-settings.index', compact('gateways'));
    }

    /**
     * Update the specified payment gateway.
     */
    public function update(Request $request, PaymentGateway $gateway)
    {
        $validatedData = $request->validate([
            'is_active' => 'boolean',
            'environment' => 'nullable|in:sandbox,production',
            'credentials' => 'nullable|array'
        ]);

        $gateway->is_active = $request->has('is_active');
        
        // Dependency logic: Visa, Mastercard, and Amex require Stripe to be active and configured
        if (in_array($gateway->name, ['visa', 'mastercard', 'amex']) && $gateway->is_active) {
            $stripe = PaymentGateway::where('name', 'stripe')->first();
            $stripeReady = $stripe && $stripe->is_active && 
                           !empty($stripe->credentials['secret_key'] ?? '') && 
                           !empty($stripe->credentials['public_key'] ?? '');
            
            if (!$stripeReady) {
                return redirect()->back()->with('error', 'Cannot enable ' . $gateway->display_name . ' because Stripe integration is not active or missing API keys.');
            }
        }

        if (isset($validatedData['environment'])) {
            $gateway->environment = $validatedData['environment'];
        }

        if (isset($validatedData['credentials'])) {
            // Merge new credentials with existing ones incase of partial updates (like only updating public key)
            $existingCreds = $gateway->credentials ?? [];
            $gateway->credentials = array_merge($existingCreds, array_filter($validatedData['credentials']));
        }

        $gateway->save();

        return redirect()->back()->with('success', $gateway->display_name . ' configuration has been successfully updated.');
    }
}
