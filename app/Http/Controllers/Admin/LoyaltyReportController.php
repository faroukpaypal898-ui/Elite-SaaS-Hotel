<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LoyaltyTransaction;
use Illuminate\Support\Facades\DB;

class LoyaltyReportController extends Controller
{
    public function index()
    {
        $hotelId = session('impersonating_hotel', auth()->user()->hotel_id);

        // Top guests by points
        $topGuests = User::where('hotel_id', $hotelId)
            ->where('loyalty_points_total_earned', '>', 0)
            ->orderBy('loyalty_points_total_earned', 'desc')
            ->limit(10)
            ->get();

        // Points stats
        $stats = [
            'total_earned' => LoyaltyTransaction::where('hotel_id', $hotelId)->where('type', 'earn')->sum('points'),
            'total_redeemed' => abs(LoyaltyTransaction::where('hotel_id', $hotelId)->where('type', 'redeem')->sum('points')),
            'active_members' => User::where('hotel_id', $hotelId)->where('loyalty_points_total_earned', '>', 0)->count(),
        ];

        $stats['redemption_rate'] = $stats['total_earned'] > 0 
            ? round(($stats['total_redeemed'] / $stats['total_earned']) * 100, 2) 
            : 0;

        // Transactions last 30 days
        $recentTransactions = LoyaltyTransaction::with('user')
            ->where('hotel_id', $hotelId)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.reports.loyalty', compact('topGuests', 'stats', 'recentTransactions'));
    }
}
