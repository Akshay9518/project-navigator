@extends('layouts.app')

@section('content')
<div x-data="{ tab: 'my' , openAdd:false }">
  <div class="flex items-center justify-between mb-4">
    <div class="text-2xl font-semibold">Project Navigator</div>
    <button @click="openAdd=true" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">
      ➕ Add Task
    </button>
  </div>

  <div class="border-b mb-4">
    <nav class="-mb-px flex gap-6">
      <button @click="tab='my'" :class="tab==='my' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
        class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">My Task</button>

      <button @click="tab='sub'" :class="tab==='sub' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
        class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">Sub Task</button>
    </nav>
  </div>

  {{-- My Tasks Grid --}}
  <div x-show="tab==='my'" x-transition>
    @if($myTasks->count())
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($myTasks as $task)
          <div class="bg-white rounded-xl shadow p-4 border">
            <div class="flex items-start justify-between">
              <a href="{{ route('tasks.show',$task) }}" class="font-semibold hover:underline">{{ $task->title }}</a>
              <span class="text-xs rounded px-2 py-1
                {{ $task->priority==='high' ? 'bg-red-100 text-red-700' : ($task->priority==='low' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700') }}">
                {{ ucfirst($task->priority) }}
              </span>
            </div>
            <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $task->description }}</p>
            <div class="mt-3 flex items-center justify-between text-sm text-gray-500">
              <div>Due: {{ $task->due_date ?: '—' }}</div>
              <div>Subtasks: {{ $task->subtasks_count }}</div>
            </div>
            <div class="mt-3 flex items-center gap-2">
              <span class="text-xs rounded bg-gray-100 px-2 py-1">Status: {{ str_replace('_',' ',ucfirst($task->status)) }}</span>
              <a href="{{ route('tasks.show',$task) }}" class="ml-auto text-indigo-600 hover:underline text-sm">Open</a>
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-4">{{ $myTasks->links() }}</div>
    @else
      <div class="text-gray-500">No tasks yet.</div>
    @endif
  </div>

  {{-- Sub Tasks List --}}
  <div x-show="tab==='sub'" x-transition>
    @if($mySubtasks->count())
      <div class="space-y-3">
        @foreach ($mySubtasks as $sub)
          <div class="bg-white rounded-xl shadow p-4 border">
            <div class="flex items-center justify-between">
              <div class="font-medium">{{ $sub->title }}</div>
              <span class="text-xs rounded bg-gray-100 px-2 py-1">Status: {{ ucfirst(str_replace('_',' ',$sub->status)) }}</span>
            </div>
            <div class="mt-1 text-sm text-gray-600">Task:
              <a class="text-indigo-600 hover:underline" href="{{ route('tasks.show',$sub->task) }}">{{ $sub->task->title }}</a>
            </div>
          </div>
        @endforeach
      </div>
      <div class="mt-4">{{ $mySubtasks->links() }}</div>
    @else
      <div class="text-gray-500">No subtasks yet.</div>
    @endif
  </div>

  {{-- Add Task Modal --}}
  <div x-show="openAdd" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
    <div @click.outside="openAdd=false" class="w-full max-w-lg bg-white rounded-xl shadow-lg p-6">
      <div class="flex items-center justify-between mb-4">
        <div class="text-lg font-semibold">Create Task</div>
        <button @click="openAdd=false" class="text-gray-500 hover:text-gray-700">✖</button>
      </div>
      <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-medium mb-1">Task Title*</label>
          <input name="title" value="{{ old('title') }}" required class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
          @error('title') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Description</label>
          <textarea name="description" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-medium mb-1">Assignee*</label>
            <select name="assignee_id" required class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
              @foreach(\App\Models\User::select('id','name')->get() as $u)
                <option value="{{ $u->id }}">{{ $u->name }}</option>
              @endforeach
            </select>
            @error('assignee_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Due Date</label>
            <input type="date" name="due_date" value="{{ old('due_date') }}" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Priority</label>
          <select name="priority" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
          </select>
        </div>

        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="openAdd=false" class="rounded-lg border px-4 py-2">Cancel</button>
          <button class="rounded-lg bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">Save Task</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
