<?php

namespace App\Http\Controllers\Api\Guest;

use App\Http\Controllers\Controller;
use App\Services\AI\ConciergeService;
use Illuminate\Http\Request;

class ConciergeController extends Controller
{
    public function chat(Request $request, ConciergeService $concierge)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'hotel_id' => 'required|exists:hotels,id'
        ]);

        $response = $concierge->generateResponse(
            $request->message,
            $request->hotel_id
        );

        return response()->json([
            'reply' => $response
        ]);
    }
}
