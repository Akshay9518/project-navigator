@extends('layouts.app')

@section('content')
<div>
  <!-- Tabs -->
  <div class="flex items-center justify-between mb-6">
    <div class="flex gap-4">
      <button class="px-4 py-2 rounded-md bg-indigo-600 text-white">My Task</button>
      <button class="px-4 py-2 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200">Sub Task</button>
    </div>
    <button @click="$dispatch('open-add-task')" class="px-4 py-2 rounded-md bg-indigo-600 text-white">+ Add Task</button>
  </div>

  <!-- Kanban -->
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <!-- To Do -->
    <div class="bg-white rounded-xl shadow border flex flex-col">
      <div class="px-4 py-2 font-semibold border-b flex items-center justify-between">
        To Do <span class="text-xs bg-gray-200 text-gray-700 px-2 py-0.5 rounded-full">●</span>
      </div>
      <div class="flex-1 p-3 space-y-3">
        <!-- Task Card -->
        <div class="rounded-lg bg-indigo-50 border border-indigo-200 p-3 shadow-sm">
          <div class="flex items-center justify-between">
            <span class="text-sm font-medium">T-8088</span>
            <span class="text-xs px-2 py-0.5 rounded bg-red-600 text-white">High</span>
          </div>
          <p class="mt-2 text-sm text-gray-700">Email Verification & Authentication process…</p>
          <div class="mt-3 text-xs text-gray-500 flex items-center justify-between">
            <span>31 Mar - 1 Apr 2025</span>
            <span>10:00 AM - 05:00 PM</span>
          </div>
        </div>
      </div>
    </div>

    <!-- In Progress -->
    <div class="bg-white rounded-xl shadow border flex flex-col">
      <div class="px-4 py-2 font-semibold border-b flex items-center justify-between">
        In Progress <span class="text-xs bg-gray-200 text-gray-700 px-2 py-0.5 rounded-full">●</span>
      </div>
      <div class="flex-1 p-3 text-gray-500 text-sm">No tasks</div>
    </div>

    <!-- Hold -->
    <div class="bg-white rounded-xl shadow border flex flex-col">
      <div class="px-4 py-2 font-semibold border-b flex items-center justify-between">
        Hold <span class="text-xs bg-yellow-200 text-yellow-700 px-2 py-0.5 rounded-full">●</span>
      </div>
      <div class="flex-1 p-3 text-gray-500 text-sm">No tasks</div>
    </div>

    <!-- Abort -->
    <div class="bg-white rounded-xl shadow border flex flex-col">
      <div class="px-4 py-2 font-semibold border-b flex items-center justify-between">
        Abort <span class="text-xs bg-red-200 text-red-700 px-2 py-0.5 rounded-full">●</span>
      </div>
      <div class="flex-1 p-3 text-gray-500 text-sm">No tasks</div>
    </div>
  </div>
</div>

@include('navigator.partials.add-task-modal')
@endsection
