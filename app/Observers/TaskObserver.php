<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\TaskLog;
use Illuminate\Support\Facades\Auth;

class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function created(Task $task): void
    {
        TaskLog::create([
            'task_id' => $task->id,
            'user_id' => Auth::id() ?? $task->created_by,
            'action' => 'created',
            'to_status' => $task->status,
        ]);
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task): void
    {
        // Log status changes
        if ($task->isDirty('status')) {
            TaskLog::create([
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'action' => 'status_changed',
                'from_status' => $task->getOriginal('status'),
                'to_status' => $task->status,
            ]);
        }

        // Log assignment changes if they happen via update
        // (Note: many-to-many changes aren't caught by Model observers easily, 
        // but we can track the description/priority changes if needed)
    }
}
