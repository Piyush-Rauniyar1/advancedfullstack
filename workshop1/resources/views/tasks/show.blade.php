@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="card">
    <h1>{{ $task->title }}</h1>
    <ul class="detail-list">
        <li><span class="key">Status</span><span>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></li>
        <li><span class="key">Description</span><span>{{ $task->description ?? '—' }}</span></li>
        <li><span class="key">Due Date</span><span>{{ $task->due_date ? $task->due_date->format('M d, Y') : 'Not set' }}</span></li>
    </ul>
    <div class="actions" style="margin-top:1.25rem;">
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Edit</a>
        <a href="{{ route('tasks.index') }}" class="back-link">← Back to Tasks</a>
    </div>
</div>
@endsection
