<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubtaskRequest;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskLog;
use Illuminate\Http\Request;

class SubtaskController extends Controller
{
    public function store(StoreSubtaskRequest $request)
    {
        $sub = Subtask::create($request->validated());

        TaskLog::create([
            'task_id' => $sub->task_id,
            'user_id' => $request->user()->id,
            'action'  => 'added_subtask',
            'meta'    => ['subtask_id' => $sub->id, 'title' => $sub->title],
        ]);

        return back()->with('success','Subtask added.');
    }

    public function update(Request $request, Subtask $subtask)
    {
        $validated = $request->validate([
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'status'      => ['required','in:todo,in_progress,done'],
        ]);

        $subtask->update($validated);

        TaskLog::create([
            'task_id' => $subtask->task_id,
            'user_id' => $request->user()->id,
            'action'  => 'updated_subtask',
            'meta'    => ['subtask_id' => $subtask->id] + $validated,
        ]);

        return back()->with('success','Subtask updated.');
    }

    public function destroy(Subtask $subtask)
    {
        $taskId = $subtask->task_id;
        $subtask->delete();

        TaskLog::create([
            'task_id' => $taskId,
            'user_id' => auth()->id(),
            'action'  => 'deleted_subtask',
            'meta'    => ['subtask_id' => $subtask->id],
        ]);

        return back()->with('success','Subtask deleted.');
    }
}