@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="min-w-0 flex-auto sm:max-w-md [&_input]:w-full [&_input]:rounded-lg [&_input]:border [&_input]:border-slate-300 [&_input]:bg-white [&_input]:px-4 [&_input]:py-2">
            <label for="search" class="sr-only">Search tasks</label>
            <x-searchbar id="search" placeholder="Search tasks..." />
        </div>
        <a href="{{ route('tasks.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700">+ Add Task</a>
    </div>

    <div id="task-grid" aria-live="polite" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
        @include('tasks.partials.grid')
    </div>

    <x-modal id="task-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/tasks.js') }}"></script>
@endpush
