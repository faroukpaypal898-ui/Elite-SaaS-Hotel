<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;

/**
 * FrontendController
 *
 * Handles all public-facing guest pages for both:
 *   - Hotel-level routes (e.g. luxor.elite.app/)
 *   - Branch-level routes (e.g. luxor.elite.app/b/cairo/)
 *
 * Branch context is automatically injected by ResolveBranch middleware
 * and accessible via current_branch() helper.
 */
class FrontendController extends Controller
{
    // ── Theme Resolution ───────────────────────────────────────────────────

    /**
     * Resolve and render a themed view.
     * Priority: branch theme → hotel theme → guest-themes default → fallback view.
     */
    public function themeView(string $themePage, string $fallbackView, array $data = [])
    {
        $branch = current_branch();
        $hotel  = current_tenant();

        // Determine active theme name
        $themeName = $branch?->effectiveTheme()
            ?? $hotel?->theme_name
            ?? 'luxury';

        // Try guest-themes/{themeName}/{page}
        $guestThemePath = "guest-themes.{$themeName}.{$themePage}";
        if (view()->exists($guestThemePath)) {
            return view($guestThemePath, $this->sharedData($data));
        }

        // Try legacy admin themes (backward compat)
        $legacyPath = "themes.{$themeName}.{$themePage}";
        if (view()->exists($legacyPath)) {
            return view($legacyPath, $this->sharedData($data));
        }

        // Fallback to non-themed view
        return view($fallbackView, $this->sharedData($data));
    }

    /**
     * Merge shared context (hotel, branch, colors) into every view.
     */
    protected function sharedData(array $extra = []): array
    {
        $branch = current_branch();
        $hotel  = current_tenant();

        return array_merge([
            'hotel'         => $hotel,
            'branch'        => $branch,
            'primaryColor'  => branch_or_hotel('primary_color', '#C9A961'),
            'themeName'     => branch_or_hotel('theme_name', 'luxury'),
            'siteName'      => $branch?->name ?? $hotel?->name ?? config('app.name'),
            'isBranchSite'  => $branch !== null,
        ], $extra);
    }

    // ── Page Actions ───────────────────────────────────────────────────────

    public function index()
    {
        $branch = current_branch();
        $hotel  = current_tenant();

        // If in branch context, show branch rooms only
        if ($branch) {
            $rooms = Room::with('variants')
                ->where('branch_id', $branch->id)
                ->where('status', 1)
                ->whereNotIn('pms_status', [
                    \App\Models\Enums\RoomStatus::OUT_OF_ORDER->value,
                    \App\Models\Enums\RoomStatus::MAINTENANCE->value,
                    \App\Models\Enums\RoomStatus::BLOCKED->value,
                ])
                ->latest()
                ->paginate(9);

            $branches = collect([$branch]);
        } else {
            // Hotel-level: show featured rooms + list all active branches
            $rooms = Room::with('variants')
                ->where('status', 1)
                ->whereNotIn('pms_status', [
                    \App\Models\Enums\RoomStatus::OUT_OF_ORDER->value,
                    \App\Models\Enums\RoomStatus::MAINTENANCE->value,
                    \App\Models\Enums\RoomStatus::BLOCKED->value,
                ])
                ->latest()
                ->paginate(9);
            $branches = $hotel
                ? $hotel->branches()->where('is_active', true)->get()
                : collect();
        }

        return $this->themeView('home', 'frontend.index', compact('rooms', 'branches'));
    }

    public function rooms(Request $request, AvailabilityService $availability)
    {
        $branch = current_branch();
        $hotel  = current_tenant();

        $query = Room::with('variants')
            ->where('status', 1)
            ->whereNotIn('pms_status', [
                \App\Models\Enums\RoomStatus::OUT_OF_ORDER->value,
                \App\Models\Enums\RoomStatus::MAINTENANCE->value,
                \App\Models\Enums\RoomStatus::BLOCKED->value,
            ]);

        // Scope to branch if in branch context
        if ($branch) {
            $query->where('branch_id', $branch->id);
        } elseif ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by guest capacity
        if ($request->has('adults') || $request->has('children')) {
            $adults   = (int) $request->input('adults', 0);
            $children = (int) $request->input('children', 0);

            $query->whereHas('variants', function ($q) use ($adults, $children) {
                if ($adults > 0)   $q->where('capacity_adults', '>=', $adults);
                if ($children > 0) $q->where('capacity_children', '>=', $children);
                $q->where('status', 1);
            });
        }

        // Filter by Price Range (using variant base price for filtering)
        if ($request->has('min_price') || $request->has('max_price')) {
            $minPrice = $request->input('min_price', 0);
            $maxPrice = $request->input('max_price', 1000000);
            
            $query->whereHas('variants', function ($q) use ($minPrice, $maxPrice) {
                $q->whereBetween('price', [$minPrice, $maxPrice])->where('status', 1);
            });
        }

        // Filter by Amenities
        if ($request->filled('amenities') && is_array($request->amenities)) {
            $amenities = $request->amenities;
            foreach ($amenities as $amenityId) {
                $query->whereHas('amenities', function ($q) use ($amenityId) {
                    $q->where('amenities.id', $amenityId);
                });
            }
        }

        $rooms = $query->latest()->paginate(9);

        // Date-based availability filter
        if ($request->filled('check_in') && $request->filled('check_out')) {
            $hotelId = $hotel?->id ?? 1;
            $availableVariantIds = $availability->getAvailableVariantIds(
                $hotelId,
                $request->check_in,
                $request->check_out,
                $branch?->id
            );

            // Note: date filtering should ideally happen in the query for large datasets.
            // For now, if we filter the collection, we convert back to simple collection.
            $rooms = $rooms->getCollection()->filter(function ($room) use ($availableVariantIds) {
                $room->setRelation('variants', $room->variants->whereIn('id', $availableVariantIds));
                return $room->variants->isNotEmpty();
            });
            // We need to keep it as a paginator for appends() to work.
            // But if we filter it, the count might change.
            // For simplicity in this fix, we just use a simple collection if filtered.
        }

        $branches = $hotel
            ? $hotel->branches()->where('is_active', true)->get()
            : collect();

        // Get all amenities for the filter sidebar
        $allAmenities = \App\Models\Amenity::orderBy('name')->get();

        return $this->themeView('rooms', 'rooms.index', compact('rooms', 'branches', 'allAmenities'));
    }

    public function roomShow(Request $request)
    {
        $roomSlug = $request->route('room');
        $room = Room::where('slug', $roomSlug)->firstOrFail();

        $branch = current_branch();

        // Security: ensure room belongs to the current branch context
        if ($branch && $room->branch_id && $room->branch_id !== $branch->id) {
            abort(403, 'This room does not belong to this branch.');
        }

        $room->load(['variants' => function($q) {
            $q->where('status', 1);
        }, 'images', 'amenities']);

        // Fetch similar rooms in the same branch
        $similarRooms = Room::with('variants')
            ->where('status', 1)
            ->where('branch_id', $room->branch_id)
            ->where('id', '!=', $room->id)
            ->take(3)
            ->get();

        // Fetch active upsells for the hotel
        $upsells = \App\Models\UpsellItem::where('is_active', true)->take(4)->get();

        return $this->themeView('room-details', 'rooms.show', compact('room', 'similarRooms', 'upsells'));
    }

    public function about()
    {
        $branch = current_branch();
        $hotel  = current_tenant();

        $description = $branch?->description ?? $hotel?->description ?? '';
        
        // Data for dynamic counters
        $roomCount = $branch ? $branch->rooms()->count() : $hotel->rooms()->count();
        $staffCount = $branch ? $branch->employees()->count() : ($hotel ? $hotel->staff()->count() : 50);
        $yearsOfExp = 12; // Static for demo, could be dynamic
        $awardsCount = 18; // Static for demo

        return $this->themeView('about', 'about', compact('description', 'roomCount', 'staffCount', 'yearsOfExp', 'awardsCount'));
    }

    public function services()
    {
        return $this->themeView('facilities', 'services');
    }

    public function contact()
    {
        return $this->themeView('contact', 'contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $data = $validated;
        $data['hotel_id'] = current_tenant()->id;

        // Add branch context
        if ($branch = current_branch()) {
            $data['branch_id'] = $branch->id;
            $validated['branch_name'] = $branch->name; // For notification
        }

        \App\Models\ContactMessage::create($data);

        $admins = \App\Models\User::role('Hotel Admin')->get();
        \Illuminate\Support\Facades\Notification::send(
            $admins,
            new \App\Notifications\NewContactMessageNotification($validated)
        );

        return redirect()->back()->with('success', 'Your message has been sent. We will get back to you shortly.');
    }
}
