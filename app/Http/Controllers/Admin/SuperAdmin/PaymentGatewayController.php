<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        // Get gateways where hotel_id is null (platform level)
        $gateways = PaymentGateway::withoutGlobalScope('tenant')
            ->whereNull('hotel_id')
            ->get();
            
        return view('admin.superadmin.payments.index', compact('gateways'));
    }

    public function update(Request $request, $id)
    {
        $gateway = PaymentGateway::withoutGlobalScope('tenant')
            ->whereNull('hotel_id')
            ->where('id', $id)
            ->firstOrFail();

        $validatedData = $request->validate([
            'is_active' => 'boolean',
            'environment' => 'nullable|in:sandbox,production',
            'credentials' => 'nullable|array'
        ]);

        $gateway->is_active = $request->has('is_active');
        
        if (isset($validatedData['environment'])) {
            $gateway->environment = $validatedData['environment'];
        }

        if (isset($validatedData['credentials'])) {
            $existingCreds = $gateway->credentials ?? [];
            $gateway->credentials = array_merge($existingCreds, array_filter($validatedData['credentials']));
        }

        $gateway->save();

        return redirect()->back()->with('success', $gateway->display_name . ' configuration has been successfully updated.');
    }
}
