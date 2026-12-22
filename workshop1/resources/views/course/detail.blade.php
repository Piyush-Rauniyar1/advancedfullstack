@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="card" style="max-width:600px;">
    <h1>Course Details</h1>

    <ul class="detail-list">
        <li><span class="key">ID</span><span>{{ $course->id }}</span></li>
        <li><span class="key">Name</span><span>{{ $course->name }}</span></li>
        <li><span class="key">Description</span><span>{{ $course->description }}</span></li>
        <li><span class="key">Duration</span><span>{{ $course->duration }} weeks</span></li>
        <li><span class="key">Fee</span><span>£{{ number_format($course->fee, 2) }}</span></li>
        <li><span class="key">Difficulty</span><span>{{ $course->difficulty }}</span></li>
        <li>
            <span class="key">Active</span>
            <span>
                @if($course->is_active)
                    <span class="badge badge-yes">Yes</span>
                @else
                    <span class="badge badge-no">No</span>
                @endif
            </span>
        </li>
    </ul>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
        <a href="{{ route('courses.edit', $course) }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700">Edit Course</a>
        <a href="{{ route('courses.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50">← Back to Courses</a>
    </div>
</div>
@endsection
