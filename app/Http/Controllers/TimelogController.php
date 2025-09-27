<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTimelogRequest;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskLog;
use App\Models\Timelog;

class TimelogController extends Controller
{
    public function store(StoreTimelogRequest $request)
    {
        $type = $request->loggable_type; // task | subtask
        $id   = $request->loggable_id;

        $class = $type === 'subtask' ? Subtask::class : Task::class;

        $log = Timelog::create([
            'loggable_type' => $class,
            'loggable_id'   => $id,
            'user_id'       => $request->user()->id,
            'work_date'     => $request->work_date,
            'hours'         => $request->hours,
            'description'   => $request->description,
        ]);

        $taskId = $type === 'subtask'
            ? Subtask::find($id)?->task_id
            : $id;

        TaskLog::create([
            'task_id' => $taskId,
            'user_id' => $request->user()->id,
            'action'  => 'added_timelog',
            'meta'    => ['timelog_id' => $log->id, 'hours' => $log->hours],
        ]);

        return back()->with('success','Timelog added.');
    }

    public function destroy(Timelog $timelog)
    {
        $taskId = $timelog->loggable_type === Subtask::class
            ? $timelog->loggable->task_id
            : $timelog->loggable_id;

        $timelog->delete();

        TaskLog::create([
            'task_id' => $taskId,
            'user_id' => auth()->id(),
            'action'  => 'deleted_timelog',
            'meta'    => ['timelog_id' => $timelog->id],
        ]);

        return back()->with('success','Timelog deleted.');
    }
}