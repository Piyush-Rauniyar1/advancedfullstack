@foreach ($tasks as $task)
    <x-task-card :task="$task" />
@endforeach
<p class="col-span-full hidden py-10 text-center text-slate-500 only:block">
    No tasks found.
    @if (request()->filled('search'))
        Try a different search term.
    @endif
</p>
