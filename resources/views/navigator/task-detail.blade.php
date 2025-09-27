@extends('layouts.app')

@section('content')
{{-- Task Detail Popup look-alike (full page for simplicity, matches the flow) --}}
<div class="bg-white border rounded-xl shadow p-6">
  <div class="flex items-start justify-between gap-4">
    <div>
      <h2 class="text-xl font-semibold">{{ $task->title }}</h2>
      <p class="text-gray-600 mt-1">{{ $task->description }}</p>
      <div class="mt-2 flex flex-wrap gap-2 text-sm">
        <span class="rounded bg-gray-100 px-2 py-1">Assignee: {{ $task->assignee->name }}</span>
        <span class="rounded bg-gray-100 px-2 py-1">Due: {{ $task->due_date ?: '—' }}</span>
        <span class="rounded bg-gray-100 px-2 py-1">Priority: {{ ucfirst($task->priority) }}</span>
        <span class="rounded bg-gray-100 px-2 py-1">Status: {{ ucfirst(str_replace('_',' ',$task->status)) }}</span>
      </div>
    </div>
    <div class="flex items-center gap-2">
      <form method="POST" action="{{ route('tasks.update',$task) }}">
        @csrf @method('PUT')
        <input type="hidden" name="title" value="{{ $task->title }}">
        <input type="hidden" name="description" value="{{ $task->description }}">
        <input type="hidden" name="assignee_id" value="{{ $task->assignee_id }}">
        <input type="hidden" name="due_date" value="{{ $task->due_date }}">
        <input type="hidden" name="priority" value="{{ $task->priority }}">
        <input type="hidden" name="status" value="{{ $task->status === 'done' ? 'in_progress' : 'done' }}">
        <button class="rounded bg-emerald-600 text-white px-3 py-2 hover:bg-emerald-700">
          {{ $task->status==='done' ? 'Mark In Progress' : 'Mark Done' }}
        </button>
      </form>
      <form method="POST" action="{{ route('tasks.destroy',$task) }}" onsubmit="return confirm('Delete this task?')">
        @csrf @method('DELETE')
        <button class="rounded bg-red-600 text-white px-3 py-2 hover:bg-red-700">Delete</button>
      </form>
    </div>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">

  {{-- Subtasks --}}
  <div class="lg:col-span-1 bg-white border rounded-xl shadow p-5">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-semibold">Subtasks</h3>
      <details class="relative">
        <summary class="cursor-pointer text-indigo-600">Add Subtask</summary>
        <div class="absolute right-0 mt-2 w-80 bg-white border rounded-xl shadow p-4 z-10">
          <form method="POST" action="{{ route('subtasks.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="task_id" value="{{ $task->id }}">
            <div>
              <label class="text-sm block mb-1">Title*</label>
              <input name="title" required class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
              <label class="text-sm block mb-1">Description</label>
              <textarea name="description" rows="2" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
            </div>
            <div class="flex justify-end gap-2">
              <button class="rounded bg-indigo-600 text-white px-3 py-1.5 hover:bg-indigo-700">Save</button>
            </div>
          </form>
        </div>
      </details>
    </div>

    <div class="space-y-3">
      @forelse($task->subtasks as $sub)
        <div class="border rounded-lg p-3">
          <div class="flex items-center justify-between">
            <div class="font-medium">{{ $sub->title }}</div>
            <form method="POST" action="{{ route('subtasks.destroy',$sub) }}" onsubmit="return confirm('Delete this subtask?')">
              @csrf @method('DELETE')
              <button class="text-red-600 hover:underline text-sm">Delete</button>
            </form>
          </div>
          <div class="text-sm text-gray-600 mt-1">{{ $sub->description }}</div>
          <div class="mt-2">
            <form method="POST" action="{{ route('subtasks.update',$sub) }}" class="flex items-center gap-2">
              @csrf @method('PUT')
              <input type="hidden" name="title" value="{{ $sub->title }}">
              <input type="hidden" name="description" value="{{ $sub->description }}">
              <select name="status" class="rounded border-gray-300 text-sm">
                @foreach(['todo','in_progress','done'] as $s)
                  <option value="{{ $s }}" @selected($sub->status===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
              </select>
              <button class="rounded bg-gray-900 text-white px-3 py-1.5 text-sm">Update</button>
            </form>
          </div>
        </div>
      @empty
        <div class="text-gray-500">No subtasks yet.</div>
      @endforelse
    </div>
  </div>

  {{-- Checklist --}}
  <div class="lg:col-span-1 bg-white border rounded-xl shadow p-5">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-semibold">Checklist</h3>
      <details class="relative">
        <summary class="cursor-pointer text-indigo-600">Add Checklist</summary>
        <div class="absolute right-0 mt-2 w-80 bg-white border rounded-xl shadow p-4 z-10">
          <form method="POST" action="{{ route('checklists.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="task_id" value="{{ $task->id }}">
            <div>
              <label class="text-sm block mb-1">Title*</label>
              <input name="title" required class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="flex justify-end gap-2">
              <button class="rounded bg-indigo-600 text-white px-3 py-1.5 hover:bg-indigo-700">Save</button>
            </div>
          </form>
        </div>
      </details>
    </div>

    @forelse($task->checklists as $list)
      <div class="border rounded-lg p-3 mb-3">
        <div class="flex items-center justify-between">
          <div class="font-medium">{{ $list->title }}</div>
          <form method="POST" action="{{ route('checklists.destroy',$list) }}" onsubmit="return confirm('Delete this checklist?')">
            @csrf @method('DELETE')
            <button class="text-red-600 hover:underline text-sm">Delete</button>
          </form>
        </div>

        <div class="mt-3 space-y-2">
          @foreach($list->items as $item)
            <div class="flex items-center justify-between">
              <form method="POST" action="{{ route('checklists.items.toggle',$item) }}" class="flex items-center gap-2">
                @csrf @method('PATCH')
                <button class="rounded border px-2 py-1 text-sm">{{ $item->is_done ? 'Undo' : 'Done' }}</button>
                <span class="{{ $item->is_done ? 'line-through text-gray-500' : '' }}">{{ $item->label }}</span>
              </form>
              <form method="POST" action="{{ route('checklists.items.destroy',$item) }}">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:underline text-sm">Delete</button>
              </form>
            </div>
          @endforeach

          {{-- add item --}}
          <form method="POST" action="{{ route('checklists.items.store') }}" class="flex items-center gap-2 mt-2">
            @csrf
            <input type="hidden" name="checklist_id" value="{{ $list->id }}">
            <input name="label" placeholder="Add item..." class="flex-1 rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            <button class="rounded bg-gray-900 text-white px-3 py-1.5 text-sm">Add</button>
          </form>
        </div>
      </div>
    @empty
      <div class="text-gray-500">No checklists yet.</div>
    @endforelse
  </div>

  {{-- Timelogs + History --}}
  <div class="lg:col-span-1 space-y-6">
    <div class="bg-white border rounded-xl shadow p-5">
      <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold">Timelogs</h3>
        <details class="relative">
          <summary class="cursor-pointer text-indigo-600">Add Timelog</summary>
          <div class="absolute right-0 mt-2 w-96 bg-white border rounded-xl shadow p-4 z-10">
            <form method="POST" action="{{ route('timelogs.store') }}" class="space-y-3">
              @csrf
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="text-sm block mb-1">Type*</label>
                  <select name="loggable_type" class="w-full rounded border-gray-300">
                    <option value="task">Task</option>
                    @if($task->subtasks->count())
                      <option value="subtask">Subtask</option>
                    @endif
                  </select>
                </div>
                <div>
                  <label class="text-sm block mb-1">Date*</label>
                  <input type="date" name="work_date" required class="w-full rounded border-gray-300">
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="text-sm block mb-1">Hours*</label>
                  <input type="number" step="0.25" min="0.25" name="hours" required class="w-full rounded border-gray-300">
                </div>
                <div>
                  <label class="text-sm block mb-1">Target*</label>
                  {{-- If subtask selected, put id of first subtask by default (you can improve with JS) --}}
                  <select name="loggable_id" class="w-full rounded border-gray-300">
                    <option value="{{ $task->id }}">This Task</option>
                    @foreach($task->subtasks as $s)
                      <option value="{{ $s->id }}">Subtask: {{ $s->title }}</option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div>
                <label class="text-sm block mb-1">Description</label>
                <input name="description" class="w-full rounded border-gray-300">
              </div>

              <button class="rounded bg-indigo-600 text-white px-3 py-1.5 hover:bg-indigo-700">Save Timelog</button>
            </form>
          </div>
        </details>
      </div>

      <div class="space-y-3">
        @forelse($task->timelogs as $log)
          <div class="border rounded-lg p-3 flex items-center justify-between">
            <div>
              <div class="font-medium">{{ $log->work_date }} • {{ $log->hours }}h</div>
              <div class="text-sm text-gray-600">{{ $log->description }}</div>
            </div>
            <form method="POST" action="{{ route('timelogs.destroy',$log) }}" onsubmit="return confirm('Delete this timelog?')">
              @csrf @method('DELETE')
              <button class="text-red-600 hover:underline text-sm">Delete</button>
            </form>
          </div>
        @empty
          <div class="text-gray-500">No timelogs yet.</div>
        @endforelse
      </div>
    </div>

    <div class="bg-white border rounded-xl shadow p-5">
      <h3 class="font-semibold mb-3">Task Log History</h3>
      <div class="space-y-2">
        @forelse($task->logs as $l)
          <div class="text-sm text-gray-700">
            <span class="font-medium">{{ $l->user->name }}</span> – {{ str_replace('_',' ',$l->action) }}
            <span class="text-gray-500">({{ $l->created_at->format('Y-m-d H:i') }})</span>
          </div>
        @empty
          <div class="text-gray-500">No history yet.</div>
        @endforelse
      </div>
    </div>
  </div>

</div>
@endsection
