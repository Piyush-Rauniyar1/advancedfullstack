@props(['task'])

<article data-task-id="{{ $task->id }}" class="flex min-w-0 flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <h2 class="wrap-anywhere text-lg font-semibold">{{ $task->title }}</h2>
    <p class="mt-2 line-clamp-3 wrap-anywhere text-sm leading-6 text-slate-600">{{ $task->description }}</p>

    <div class="mt-auto flex flex-wrap items-center justify-between gap-2 py-5">
        <span @class([
            'rounded-full px-3 py-1 text-xs font-semibold',
            'bg-amber-100 text-amber-900' => $task->status === 'pending',
            'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
            'bg-emerald-100 text-emerald-800' => $task->status === 'completed',
        ])>
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
        <span class="text-sm text-slate-600">Due: {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</span>
    </div>

    <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 text-sm font-medium">
        <a href="{{ route('tasks.show', $task) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-white hover:bg-indigo-700">View</a>
        <a href="{{ route('tasks.edit', $task) }}" class="rounded-md bg-slate-100 px-3 py-2 hover:bg-slate-200">Edit</a>
        <button type="button" class="ml-auto cursor-pointer rounded-md px-3 py-2 text-red-700 hover:bg-red-50"
                data-id="{{ $task->id }}" onclick="openDeleteModal(this)">Delete</button>
    </div>
</article>
