<?php

namespace App\Http\Controllers;

use App\Models\RoomVariant;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Services\GuestThemeRegistry;
use App\Services\AvailabilityService;

class BookingProcessController extends Controller
{
    protected AvailabilityService $availabilityService;
    protected GuestThemeRegistry $themeRegistry;

    public function __construct(AvailabilityService $availabilityService, GuestThemeRegistry $themeRegistry)
    {
        $this->availabilityService = $availabilityService;
        $this->themeRegistry = $themeRegistry;
    }

    public function checkout(Request $request)
    {
        // Support array from frontend (filtered to remove empty values)
        $variantIds = array_filter($request->room_variant_ids ?? []);
        
        // Backward compatibility
        if (empty($variantIds) && $request->room_variant_id) {
            $variantIds = [$request->room_variant_id];
        }

        if (empty($variantIds)) {
            return redirect()->back()->with('error', 'Please select at least one room.');
        }

        if (count($variantIds) > 3) {
            return redirect()->back()->with('error', 'You can only book up to 3 rooms at a time.');
        }

        // Fetch variants based on selected IDs (can contain duplicates if user selected same room twice)
        // We use a manual collection to preserve duplicates
        $variants = collect();
        foreach ($variantIds as $id) {
            $v = RoomVariant::find($id);
            if ($v) $variants->push($v);
        }

        if ($variants->isEmpty()) {
            return redirect()->back()->with('error', 'Invalid rooms selected.');
        }

        $checkIn = $request->check_in ? Carbon::parse($request->check_in) : now();
        $checkOut = $request->check_out ? Carbon::parse($request->check_out) : now()->addDay();
        
        $pricingEngine = app(\App\Services\PricingEngine::class);
        
        $nights = 0;
        $total = 0;
        $originalTotal = 0;
        $hasAdjustments = false;
        $priceBreakdown = [];

        // Calculate for each selected room
        foreach ($variants as $variant) {
            $pricingResult = $pricingEngine->calculate($variant, $checkIn->format('Y-m-d'), $checkOut->format('Y-m-d'));
            $nights = $pricingResult['nights']; // same for all rooms in this transaction
            $total += $pricingResult['final_total'];
            $originalTotal += $pricingResult['original_total'];
            $hasAdjustments = $hasAdjustments || $pricingResult['has_adjustments'];
            // Just store the first one's breakdown for UI simplicity, or you could aggregate.
            if (empty($priceBreakdown)) {
                $priceBreakdown = $pricingResult['breakdown'];
            }
        }
        
        $user = auth()->user();
        $loyaltyMultiplier = match($user->loyalty_tier ?? 'basic') {
            'silver'   => 1.2,
            'gold'     => 1.5,
            'platinum' => 2.0,
            default    => 1.0,
        };

        $loyaltyPoints = $user ? $user->loyalty_points_balance : 0;
        $maxRedeemable = floor($total * 100); // 1 USD = 100 points
        if ($loyaltyPoints < $maxRedeemable) {
            $maxRedeemable = $loyaltyPoints;
        }

        // For backward compatibility in checkout view, we pass the first variant as $variant
        // and all variants as $variants
        $variant = $variants->first();
        
        $hotel = current_tenant();
        $themeName = $branch?->effectiveTheme() ?? $hotel?->theme_name ?? 'luxury';
        $themeViewPath = $this->themeRegistry->viewPath($themeName, 'checkout');

        // Fetch active upsells for the hotel
        $upsells = \App\Models\UpsellItem::where('is_active', true)->get();

        if (view()->exists($themeViewPath)) {
            return view($themeViewPath, compact('variant', 'variants', 'nights', 'total', 'originalTotal', 'hasAdjustments', 'priceBreakdown', 'checkIn', 'checkOut', 'loyaltyMultiplier', 'loyaltyPoints', 'maxRedeemable', 'upsells'));
        }

        return view('booking.checkout', compact('variant', 'variants', 'nights', 'total', 'originalTotal', 'hasAdjustments', 'priceBreakdown', 'checkIn', 'checkOut', 'loyaltyMultiplier', 'loyaltyPoints', 'maxRedeemable', 'upsells'));
    }

    public function validateCoupon(Request $request, \App\Services\CouponService $couponService)
    {
        $request->validate(['code' => 'required|string', 'amount' => 'required|numeric']);
        $result = $couponService->validate($request->code, app('tenant')->id, $request->amount);

        if ($result['valid']) {
            $discount = $result['coupon']->calculateDiscount($request->amount);
            return response()->json([
                'valid' => true,
                'discount' => $discount,
                'new_total' => $request->amount - $discount,
                'message' => 'Coupon applied successfully!'
            ]);
        }

        return response()->json(['valid' => false, 'message' => $result['message']]);
    }

    public function store(Request $request, \App\Services\CouponService $couponService, \App\Services\AvailabilityService $availability)
    {
        // Support array from frontend
        $variantIds = array_filter($request->room_variant_ids ?? []);
        
        // Backward compatibility
        if (empty($variantIds) && $request->room_variant_id) {
            $variantIds = [$request->room_variant_id];
        }
        
        $request->merge(['room_variant_ids' => $variantIds]);

        $request->validate([
            'room_variant_ids'   => 'required|array|min:1|max:3',
            'room_variant_ids.*' => 'exists:room_variants,id',
            'check_in'           => 'required|date|after_or_equal:today',
            'check_out'          => 'required|date|after:check_in',
            'coupon_code'        => 'nullable|string',
        ]);

        $checkIn       = $request->check_in;
        $checkOut      = $request->check_out;
        $pricingEngine = app(\App\Services\PricingEngine::class);
        $currencyService = app(\App\Services\CurrencyService::class);

        $variantQuantities = array_count_values($variantIds);

        // ✅ ATOMIC: all availability check + booking creation happens inside
        $createdBookings = $availability->lockAndBookMultiple($variantQuantities, $checkIn, $checkOut, function ($lockedVariants) use (
            $request, $couponService, $pricingEngine, $currencyService, $checkIn, $checkOut
        ) {
            $parentBookingNumber = 'RIX' . strtoupper(uniqid());
            $bookings = [];
            $totalStayPrice = 0;
            $nights = 0;
            $hotel = null;
            $branch = null;
            
            // Calculate total first for coupon application
            foreach ($lockedVariants as $variant) {
                if (!$hotel) $hotel = $variant->room->hotel;
                if (!$branch) $branch = $variant->room->branch;
                $pricingResult = $pricingEngine->calculate($variant, $checkIn, $checkOut);
                $totalStayPrice += $pricingResult['final_total'];
                $nights = $pricingResult['nights'];
            }

            // ── Currency ──────────────────────────────────────────────────
            $currencyCode = $request->currency ?? $branch?->currency ?? $hotel->currency ?? 'USD';
            $exchangeRate = $currencyService->getRate($currencyCode);

            // ── Coupon ────────────────────────────────────────────────────
            // ── Coupon ────────────────────────────────────────────────────
            $couponId      = null;
            $couponDiscount = 0;
            if ($request->coupon_code) {
                $couponResult = $couponService->validate($request->coupon_code, $hotel->id, $totalStayPrice);
                if ($couponResult['valid']) {
                    $coupon        = $couponResult['coupon'];
                    $couponId      = $coupon->id;
                    $couponDiscount = $couponService->apply($coupon, $totalStayPrice);
                }
            }

            // ── Loyalty Redemption ────────────────────────────────────────
            $loyaltyDiscount = 0;
            if ($request->redeem_points && $request->redeem_points > 0) {
                $user = auth()->user();
                if ($user->loyalty_points_balance >= $request->redeem_points) {
                    $loyaltyService = app(\App\Services\LoyaltyService::class);
                    $loyaltyDiscount = $request->redeem_points / 100;
                    
                    if ($loyaltyDiscount > ($totalStayPrice - $couponDiscount)) {
                        $loyaltyDiscount = $totalStayPrice - $couponDiscount;
                    }

                    $loyaltyService->redeemPoints($user, $request->redeem_points);
                }
            }

            $totalDiscount = $couponDiscount + $loyaltyDiscount;
            
            $discountPerRoom = count($lockedVariants) > 0 ? $totalDiscount / count($lockedVariants) : 0;

            foreach ($lockedVariants as $variant) {
                $pricingResult = $pricingEngine->calculate($variant, $checkIn, $checkOut);
                $roomTotal = $pricingResult['final_total'] - $discountPerRoom;
                if ($roomTotal < 0) $roomTotal = 0;

                $baseAmount = $currencyService->convert($roomTotal, $currencyCode, $hotel->currency ?? 'USD');

                $booking = Booking::create([
                    'user_id'          => auth()->id(),
                    'hotel_id'         => $hotel->id,
                    'branch_id'        => $variant->room->branch_id ?? null,
                    'room_variant_id'  => $variant->id,
                    'coupon_id'        => $couponId,
                    'check_in'         => $checkIn,
                    'check_out'        => $checkOut,
                    'total_amount'     => $roomTotal,
                    'discount_amount'  => $discountPerRoom,
                    'currency_code'    => $currencyCode,
                    'exchange_rate'    => $exchangeRate,
                    'base_amount'      => $baseAmount,
                    'price_breakdown'  => $pricingResult['breakdown'],
                    'price_frozen_at'  => now(),
                    'status'           => 'pending',
                    'payment_status'   => 'unpaid',
                    'booking_number'   => $parentBookingNumber, // Share same number for group
                    'special_requests' => $request->notes,
                    'whatsapp_phone'   => $request->whatsapp_phone,
                ]);

                // ── Upsells ───────────────────────────────────────────────────
                // Apply upsells only to the first room to avoid charging N times
                if (count($bookings) === 0 && $request->has('upsells') && is_array($request->upsells)) {
                    $upsellTotal = 0;
                    foreach ($request->upsells as $upsellId => $quantity) {
                        if ($quantity > 0) {
                            $item = \App\Models\UpsellItem::find($upsellId);
                            if ($item && $item->is_active) {
                                $upsellPrice = $pricingEngine->calculateUpsellPrice($item, $quantity, $nights);
                                $upsellTotal += $upsellPrice;

                                \App\Models\BookingUpsell::create([
                                    'booking_id'       => $booking->id,
                                    'upsell_item_id'   => $item->id,
                                    'quantity'         => $quantity,
                                    'price_at_booking' => $upsellPrice / $quantity, // Store unit price
                                ]);
                            }
                        }
                    }

                    if ($upsellTotal > 0) {
                        $booking->total_amount += $upsellTotal;
                        $booking->base_amount   = $currencyService->convert(
                            $booking->total_amount, $booking->currency_code, $hotel->currency ?? 'USD'
                        );
                        $booking->save();
                    }
                }

                $bookings[] = $booking;
            }

            return $bookings;
        });

        if (!$createdBookings || count($createdBookings) === 0) {
            return redirect()->back()->with(
                'error',
                'Sorry, one or more of the selected rooms are no longer available. Please choose different dates or rooms.'
            );
        }

        \App\Events\BookingCreated::dispatch($createdBookings[0]);

        return redirect()->route('booking.payment', $createdBookings[0]);
    }

    public function payment(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $groupBookings = Booking::where('booking_number', $booking->booking_number)->get();
        $groupTotal = $groupBookings->sum('total_amount');

        $gateways = \App\Models\PaymentGateway::where('is_active', true)->get();
        return view('booking.payment', compact('booking', 'groupBookings', 'groupTotal', 'gateways'));
    }

    public function success(Request $request, Booking $booking, \App\Services\AccountingService $accounting)
    {
        // 1. Security check: Only the owner can view this page
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // 2. Verification logic for external providers
        if ($booking->payment_status !== 'paid') {
            $isVerified = false;

            // Handle Stripe Verification
            if ($request->has('session_id')) {
                $gateway = \App\Models\PaymentGateway::where('name', 'stripe')->first();
                if ($gateway && !empty($gateway->credentials['secret_key'])) {
                    try {
                        \Stripe\Stripe::setApiKey($gateway->credentials['secret_key']);
                        $session = \Stripe\Checkout\Session::retrieve($request->session_id);
                        if ($session->payment_status === 'paid') {
                            $isVerified = true;
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Stripe verification failed: ' . $e->getMessage());
                    }
                }
            }
            
            // Handle PayPal Verification 
            elseif ($request->has('token')) {
                $gateway = \App\Models\PaymentGateway::where('name', 'paypal')->first();
                if ($gateway && !empty($gateway->credentials['client_id'])) {
                    try {
                        $config = [
                            'mode'    => $gateway->environment ?? 'sandbox',
                            'sandbox' => [
                                'client_id'     => $gateway->credentials['client_id'],
                                'client_secret' => $gateway->credentials['client_secret'],
                            ],
                            'live' => [
                                'client_id'     => $gateway->credentials['client_id'],
                                'client_secret' => $gateway->credentials['client_secret'],
                            ],
                            'payment_action' => 'Sale',
                            'currency'       => 'USD',
                            'notify_url'     => '',
                            'locale'         => 'en_US',
                            'validate_ssl'   => true,
                        ];
                        $provider = new \Srmklive\PayPal\Services\PayPal($config);
                        $provider->getAccessToken();
                        $response = $provider->showOrderDetails($request->token);
                        
                        if (isset($response['status']) && $response['status'] === 'COMPLETED') {
                            $isVerified = true;
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('PayPal verification failed: ' . $e->getMessage());
                    }
                }
            }

            if ($isVerified) {
                Booking::where('booking_number', $booking->booking_number)->update(['payment_status' => 'paid']);
                
                // Record the payment in the Ledger
                $groupBookings = Booking::where('booking_number', $booking->booking_number)->get();
                foreach ($groupBookings as $b) {
                    $accounting->recordPayment($b, 'bank');
                }
                
                // Notify Admins
                $admins = \App\Models\User::role(['Super Admin', 'Hotel Admin'])->get();
                \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\PaymentReceivedNotification($booking));
            } else {
                return redirect()->route('booking.payment', $booking)->with('error', 'We could not verify your payment. Please contact support if you believe this is an error.');
            }
        }

        $booking->load('variant.room');
        return view('booking.success', compact('booking'));
    }

    public function myAccount()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['variant.room', 'guestDocuments'])
            ->latest()
            ->get();
            
        return (new FrontendController())->themeView('dashboard', 'user.dashboard', compact('bookings'));
    }

    public function requestCancellation(Booking $booking, \App\Services\RefundService $refundService)
    {
        // Only confirmed bookings can be requested for cancellation
        if ($booking->user_id == auth()->id() && $booking->status == 'confirmed') {
            
            // Fully automated refund process
            $refundDetails = $refundService->processRefund($booking);
            
            $admins = \App\Models\User::role('Hotel Admin')->get();
            \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\BookingCancellationRequestNotification($booking));

            $message = 'Booking cancelled successfully. Based on our policy, you have been refunded ' . $refundDetails['percentage'] . '% ($' . number_format($refundDetails['amount'], 2) . ').';
            return redirect()->back()->with('success', $message);
        }

        return redirect()->back()->with('error', 'Unable to cancel booking at this time.');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp_phone' => 'required|string|max:255',
        ]);

        auth()->user()->update($request->only('name', 'whatsapp_phone'));

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function selfCheckin(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'document_type' => 'required|in:id_card,passport,other',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = $request->file('document_file')->store('private/guest_docs');

        $booking->guestDocuments()->create([
            'document_type' => $request->document_type,
            'file_path' => $path,
            'is_verified' => false,
        ]);

        return redirect()->back()->with('success', 'Document uploaded securely. Our team will verify it shortly.');
    }

    public function downloadInvoice(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }
        
        return (new \App\Http\Controllers\Admin\InvoiceController())->download($booking);
    }
}
