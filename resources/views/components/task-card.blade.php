@props(['task'])

<div class="rounded-lg bg-gradient-to-br from-indigo-50 to-white border border-indigo-200 p-3 shadow-sm">
  <div class="flex items-center justify-between">
    <span class="text-sm font-medium">{{ $task->code ?? 'T-0000' }}</span>
    <span class="text-xs px-2 py-0.5 rounded
      @if($task->priority=='High') bg-red-600 text-white
      @elseif($task->priority=='Medium') bg-yellow-500 text-black
      @else bg-green-600 text-white @endif">
      {{ $task->priority }}
    </span>
  </div>
  <p class="mt-2 text-sm text-gray-700 line-clamp-2">{{ $task->title ?? 'Untitled Task' }}</p>
  <div class="mt-3 text-xs text-gray-500 flex items-center justify-between">
    <span>{{ $task->start_date?->format('d M') }} - {{ $task->end_date?->format('d M Y') }}</span>
    <span>{{ $task->start_time }} - {{ $task->end_time }}</span>
  </div>
</div>
