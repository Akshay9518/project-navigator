<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChecklistItemRequest;
use App\Http\Requests\StoreChecklistRequest;
use App\Models\Checklist;
use App\Models\ChecklistItem;
use App\Models\TaskLog;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    public function store(StoreChecklistRequest $request)
    {
        $checklist = Checklist::create($request->validated());

        TaskLog::create([
            'task_id' => $checklist->task_id,
            'user_id' => $request->user()->id,
            'action'  => 'added_checklist',
            'meta'    => ['checklist_id' => $checklist->id, 'title' => $checklist->title],
        ]);

        return back()->with('success','Checklist added.');
    }

    public function addItem(StoreChecklistItemRequest $request)
    {
        $item = ChecklistItem::create($request->validated());

        $taskId = $item->checklist->task_id;
        TaskLog::create([
            'task_id' => $taskId,
            'user_id' => $request->user()->id,
            'action'  => 'added_checklist_item',
            'meta'    => ['item_id' => $item->id, 'label' => $item->label],
        ]);

        return back()->with('success','Checklist item added.');
    }

    public function toggleItem(ChecklistItem $item)
    {
        $item->update(['is_done' => ! $item->is_done]);

        TaskLog::create([
            'task_id' => $item->checklist->task_id,
            'user_id' => auth()->id(),
            'action'  => $item->is_done ? 'completed_checklist_item' : 'reopened_checklist_item',
            'meta'    => ['item_id' => $item->id, 'label' => $item->label],
        ]);

        return back()->with('success','Checklist item updated.');
    }

    public function destroyChecklist(Checklist $checklist)
    {
        $taskId = $checklist->task_id;
        $checklist->delete();

        TaskLog::create([
            'task_id' => $taskId,
            'user_id' => auth()->id(),
            'action'  => 'deleted_checklist',
            'meta'    => ['checklist_id' => $checklist->id],
        ]);

        return back()->with('success','Checklist deleted.');
    }

    public function destroyItem(ChecklistItem $item)
    {
        $taskId = $item->checklist->task_id;
        $item->delete();

        TaskLog::create([
            'task_id' => $taskId,
            'user_id' => auth()->id(),
            'action'  => 'deleted_checklist_item',
            'meta'    => ['item_id' => $item->id],
        ]);

        return back()->with('success','Checklist item deleted.');
    }
}