<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::role('Customer')
            ->search($request->search)
            ->latest()
            ->paginate(15);

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        $customer->load(['bookings' => function($q) {
            $q->latest();
        }, 'bookings.variant.room']);

        return view('admin.customers.show', compact('customer'));
    }
}
