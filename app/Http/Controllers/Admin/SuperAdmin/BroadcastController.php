<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\PlatformBroadcast;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class BroadcastController extends Controller
{
    public function index(Request $request)
    {
        $broadcasts = PlatformBroadcast::with('user')
            ->search($request->search)
            ->latest()
            ->paginate(10);
        return view('admin.superadmin.broadcasts.index', compact('broadcasts'));
    }

    public function create()
    {
        return view('admin.superadmin.broadcasts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'type'    => 'required|in:info,warning,danger,success',
        ]);

        $broadcast = PlatformBroadcast::create([
            'user_id'        => auth()->id(),
            'title'          => $request->title,
            'message'        => $request->message,
            'type'           => $request->type,
            'is_active'      => $request->has('is_active'),
            'is_dismissible' => $request->has('is_dismissible'),
            'link_url'       => $request->link_url,
            'link_label'     => $request->link_label,
            'starts_at'      => $request->starts_at,
            'ends_at'        => $request->ends_at,
        ]);

        ActivityLog::log('broadcast_created', $broadcast);

        return redirect()->route('superadmin.broadcasts.index')->with('success', 'Broadcast created successfully.');
    }

    public function edit(PlatformBroadcast $broadcast)
    {
        return view('admin.superadmin.broadcasts.edit', compact('broadcast'));
    }

    public function update(Request $request, PlatformBroadcast $broadcast)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'type'    => 'required|in:info,warning,danger,success',
        ]);

        $broadcast->update([
            'title'          => $request->title,
            'message'        => $request->message,
            'type'           => $request->type,
            'is_active'      => $request->has('is_active'),
            'is_dismissible' => $request->has('is_dismissible'),
            'link_url'       => $request->link_url,
            'link_label'     => $request->link_label,
            'starts_at'      => $request->starts_at,
            'ends_at'        => $request->ends_at,
        ]);

        ActivityLog::log('broadcast_updated', $broadcast);

        return redirect()->route('superadmin.broadcasts.index')->with('success', 'Broadcast updated successfully.');
    }

    public function destroy(PlatformBroadcast $broadcast)
    {
        $title = $broadcast->title;
        $broadcast->delete();

        ActivityLog::log('broadcast_deleted', null, ['title' => $title]);

        return redirect()->route('superadmin.broadcasts.index')->with('success', 'Broadcast deleted successfully.');
    }
}
