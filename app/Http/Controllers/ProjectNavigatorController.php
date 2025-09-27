<?php

namespace App\Http\Controllers;

use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Http\Request;

class ProjectNavigatorController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // My Tasks: tasks assigned to me
        $myTasks = Task::withCount('subtasks')
            ->where('assignee_id', $user->id)
            ->latest()->paginate(8, ['*'], 'my_tasks');

        // My Subtasks: subtasks of tasks where I'm assignee
        $mySubtasks = Subtask::with('task')
            ->whereHas('task', fn($q) => $q->where('assignee_id', $user->id))
            ->latest()->paginate(8, ['*'], 'my_subtasks');

        return view('navigator.index', compact('myTasks', 'mySubtasks'));
    }
}