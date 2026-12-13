@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h1 style="margin-bottom:0;">Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Add Task</a>
    </div>

    <x-searchbar id="search" placeholder="Search tasks..." />

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
                <tr>
                    <td><strong>{{ $task->title }}</strong></td>
                    <td>
                        <span class="badge badge-{{ $task->status }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>
                    <td>{{ $task->due_date ? $task->due_date->format('M d, Y') : 'Not set' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline">View</a>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Edit</a>
                            <button class="btn btn-danger" data-id="{{$task->id}}" onclick="openDeleteModal(this)">Delete</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:var(--muted); padding:2rem;">
                        No tasks found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

<x-modal id="task-modal" />

@push('scripts')
<script src="{{asset('js/tasks.js')}}"></script>
@endpush
