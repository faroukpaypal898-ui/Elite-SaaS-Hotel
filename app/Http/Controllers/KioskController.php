<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Self Check-in Kiosk Controller
 * Phase 5.19 — Allows guests to check themselves in via a tablet/touch terminal.
 *
 * Flow:
 *   1. /b/{branch}/kiosk                    -> Welcome screen (welcome)
 *   2. POST /b/{branch}/kiosk/lookup        -> Find booking by code + last name
 *   3. /b/{branch}/kiosk/confirm/{booking}  -> Show details, sign T&Cs
 *   4. POST /b/{branch}/kiosk/checkin/{b}   -> Mark checked-in, issue room
 *   5. /b/{branch}/kiosk/done/{booking}     -> Success + key/QR display
 */
class KioskController extends Controller
{
    public function welcome()
    {
        return view('kiosk.welcome', [
            'branch' => app('branch'),
        ]);
    }

    public function lookup(Request $request)
    {
        $data = $request->validate([
            'booking_number' => 'required|string|max:64',
            'last_name'      => 'required|string|max:120',
        ]);

        $branch = app('branch');

        $booking = Booking::query()
            ->where('branch_id', $branch->id)
            ->where('booking_number', $data['booking_number'])
            ->whereHas('user', function ($q) use ($data) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($data['last_name']) . '%']);
            })
            ->first();

        if (! $booking) {
            return back()
                ->withInput()
                ->withErrors(['booking_number' => __('frontend.kiosk.not_found')]);
        }

        if ($booking->status === 'checked_in') {
            return redirect()->route('branch.kiosk.done', [
                'branch'  => $branch->slug,
                'booking' => $booking->id,
            ])->with('info', __('frontend.kiosk.already_checked_in'));
        }

        if ($booking->payment_status !== 'paid') {
            return back()->withErrors([
                'booking_number' => __('frontend.kiosk.payment_required'),
            ]);
        }

        return redirect()->route('branch.kiosk.confirm', [
            'branch'  => $branch->slug,
            'booking' => $booking->id,
        ]);
    }

    public function confirm(Booking $booking)
    {
        $this->authorizeBranch($booking);

        return view('kiosk.confirm', [
            'branch'  => app('branch'),
            'booking' => $booking->load(['user', 'roomVariant.room']),
        ]);
    }

    public function checkin(Request $request, Booking $booking)
    {
        $this->authorizeBranch($booking);

        $request->validate([
            'id_document' => 'nullable|image|max:4096',
            'signature'   => 'required|string',
            'agree_terms' => 'required|accepted',
        ]);

        DB::transaction(function () use ($booking, $request) {
            $idPath = null;
            if ($request->hasFile('id_document')) {
                $idPath = $request->file('id_document')
                    ->store('kiosk/id-documents/' . $booking->id, 'private');
            }

            $booking->update([
                'status' => 'checked_in',
            ]);

            \App\Models\ActivityLog::create([
                'user_id'    => $booking->user_id,
                'hotel_id'   => $booking->hotel_id,
                'action'     => 'kiosk_self_checkin',
                'properties' => [
                    'booking_id'    => $booking->id,
                    'branch_id'     => $booking->branch_id,
                    'id_document'   => $idPath,
                    'signature_set' => true,
                    'checked_in_at' => now()->toIso8601String(),
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()->route('branch.kiosk.done', [
            'branch'  => app('branch')->slug,
            'booking' => $booking->id,
        ]);
    }

    public function done(Booking $booking)
    {
        $this->authorizeBranch($booking);

        return view('kiosk.done', [
            'branch'  => app('branch'),
            'booking' => $booking->load(['user', 'roomVariant.room']),
        ]);
    }

    protected function authorizeBranch(Booking $booking): void
    {
        $branch = app('branch');
        abort_unless($booking->branch_id === $branch->id, 404);
    }
}
