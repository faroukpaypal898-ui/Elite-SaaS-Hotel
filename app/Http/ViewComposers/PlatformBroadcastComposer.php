<?php

namespace App\Http\ViewComposers;

use App\Models\PlatformBroadcast;
use Illuminate\View\View;

class PlatformBroadcastComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view)
    {
        // Fetch the latest active broadcast
        $broadcast = PlatformBroadcast::active()->latest()->first();

        // If it exists and matches dismissal in session, hide it
        if ($broadcast) {
            $dismissed = session('dismissed_broadcasts', []);
            if (in_array($broadcast->id, $dismissed)) {
                $broadcast = null;
            }
        }

        $view->with('activeBroadcast', $broadcast);
    }
}
