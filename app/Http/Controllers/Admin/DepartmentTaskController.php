<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DepartmentTask;
use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\TaskStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class DepartmentTaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $query = DepartmentTask::where('hotel_id', $user->hotel_id)
            ->where('department_id', $user->department_id);

        if ($user->branch_id) {
            $query->where('branch_id', $user->branch_id);
        }

        // Operational staff only see tasks assigned to them or unassigned in their dept
        $jobTitle = DB::table('job_titles')->find($user->job_title_id);
        if ($jobTitle && $jobTitle->level > 4) {
            $query->where(function($q) use ($user) {
                $q->where('assigned_to', $user->id)
                  ->orWhereNull('assigned_to');
            });
        }

        $tasks = $query->with(['assigner', 'assignee'])->latest()->paginate(20);
        
        return view('admin.tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Authorization: Only Level 1-4 can assign tasks
        $jobTitle = DB::table('job_titles')->find($user->job_title_id);
        if (!$jobTitle || $jobTitle->level > 4) {
            return back()->with('error', 'Unauthorized to assign tasks.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high,emergency',
            'due_at' => 'nullable|date',
        ]);

        $task = DepartmentTask::create([
            'hotel_id' => $user->hotel_id,
            'branch_id' => $user->branch_id,
            'department_id' => $user->department_id,
            'assigned_by' => $user->id,
            'assigned_to' => $request->assigned_to,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'pending',
            'due_at' => $request->due_at,
            'metadata' => $request->metadata,
        ]);

        // Notify Assignee
        if ($task->assigned_to) {
            $assignee = User::find($task->assigned_to);
            if ($assignee) {
                $assignee->notify(new TaskAssigned($task));
            }
        }

        return back()->with('success', 'Task assigned successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $task = DepartmentTask::findOrFail($id);
        $user = auth()->user();
        
        // Authorization: Must be assigned to or the assigner
        if ($task->assigned_to != $user->id && $task->assigned_by != $user->id) {
            return back()->with('error', 'Unauthorized.');
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $oldStatus = $task->status;
        $task->update([
            'status' => $request->status,
            'completed_at' => $request->status == 'completed' ? now() : null,
        ]);

        // Notify Assigner if someone else updated it
        if ($task->assigned_by != $user->id && $oldStatus != $task->status) {
            $assigner = User::find($task->assigned_by);
            if ($assigner) {
                $assigner->notify(new TaskStatusUpdated($task, $user));
            }
        }

        return back()->with('success', 'Task status updated.');
    }
}
