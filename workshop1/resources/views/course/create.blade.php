@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<div class="mx-auto w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Create Course</h1>

    <form class="space-y-5" action="{{ route('courses.store') }}" method="POST">
        @csrf

        <x-form-input label="Name" name="name" type="text" :value="old('name')" placeholder="Course name" />

        <x-form-textarea label="Description" name="description" placeholder="Brief description">{{ old('description') }}</x-form-textarea>

        <x-form-input label="Duration (weeks)" name="duration" type="number" :value="old('duration')" placeholder="e.g. 12" />

        <x-form-input label="Fee (£)" name="fee" type="number" step="0.01" :value="old('fee')" placeholder="e.g. 299.99" />

        <x-form-select label="Difficulty" name="difficulty">
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}"
                    {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </x-form-select>

        <div class="flex items-center gap-2">
            <input type="hidden" name="is_active" value="0">
            <input class="size-4 accent-blue-600" type="checkbox" id="is_active" name="is_active" value="1"
                {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}>
            <label for="is_active" class="cursor-pointer text-sm font-medium">Active</label>
        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700">Create Course</button>
            <a href="{{ route('courses.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50">← Back to Courses</a>
        </div>
    </form>
</div>
@endsection
