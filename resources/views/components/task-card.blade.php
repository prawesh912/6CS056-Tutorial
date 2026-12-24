@props(['task'])
@php
    $statusClasses = match($task->status) {
        'pending' => 'bg-yellow-100 text-yellow-800',
        'in_progress' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
        default => 'bg-gray-100 text-gray-800',
    };
    $statusLabel = ucfirst(str_replace('_', ' ', $task->status));
@endphp
<div class="task-card flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition">
    <div class="mb-3">
        <h3 class="text-lg font-semibold text-gray-900">{{ $task->title }}</h3>
    </div>
    <p class="mb-4 flex-1 text-sm text-gray-600 line-clamp-3">{{ $task->description ?? 'No description provided.' }}</p>
    <div class="mb-4 flex items-center justify-between gap-2">
        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusClasses }}">{{ $statusLabel }}</span>
        <span class="text-xs text-gray-500">{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'Not set' }}</span>
    </div>
    <div class="flex flex-wrap gap-2 border-t border-gray-100 pt-4">
        <a href="{{ route('tasks.show', $task) }}" class="rounded bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-800 hover:bg-gray-200 transition">View</a>
        @can('manage-tasks', $task)
            <a href="{{ route('tasks.edit', $task) }}" class="rounded bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700 transition">Edit</a>
            <button type="button" class="rounded bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 cursor-pointer transition" data-id="{{ $task->id }}" onclick="openDeleteConfirmation(this)">Delete</button>
        @endcan
    </div>
</div>
