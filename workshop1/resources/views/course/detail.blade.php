@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="mx-auto w-full max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Course Details</h1>

    <ul class="grid grid-cols-1 gap-5 border-y border-slate-200 py-6 font-medium wrap-anywhere md:grid-cols-2">
        <li><span class="mb-1 block text-sm font-normal text-slate-500">ID</span><span>{{ $course->id }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Name</span><span>{{ $course->name }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Description</span><span>{{ $course->description }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Duration</span><span>{{ $course->duration }} weeks</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Fee</span><span>£{{ number_format($course->fee, 2) }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Difficulty</span><span>{{ $course->difficulty }}</span></li>
        <li>
            <span class="mb-1 block text-sm font-normal text-slate-500">Active</span>
            <span>
                @if($course->is_active)
                    <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">Yes</span>
                @else
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">No</span>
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
