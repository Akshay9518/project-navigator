<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use App\Models\TaskLog;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request)
    {
        $task = Task::create([
            'creator_id'  => $request->user()->id,
            'assignee_id' => $request->assignee_id,
            'title'       => $request->title,
            'description' => $request->description,
            'due_date'    => $request->due_date,
            'priority'    => $request->priority ?? 'medium',
        ]);

        TaskLog::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'action'  => 'created_task',
            'meta'    => ['title' => $task->title],
        ]);

        return back()->with('success','Task added successfully.');
    }

    public function show(Task $task)
    {
        $task->load(['creator','assignee','subtasks','checklists.items','timelogs.user','logs.user']);
        $users = \App\Models\User::select('id','name')->get();
        return view('navigator.task-detail', compact('task','users'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'assignee_id' => ['required','exists:users,id'],
            'due_date'    => ['nullable','date'],
            'priority'    => ['required','in:low,medium,high'],
            'status'      => ['required','in:todo,in_progress,done'],
        ]);

        $task->update($validated);

        TaskLog::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'action'  => 'updated_task',
            'meta'    => $validated,
        ]);

        return back()->with('success','Task updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('navigator.index')->with('success','Task deleted.');
    }
}