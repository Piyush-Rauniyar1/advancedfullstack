@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="mx-auto w-full max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Student Details</h1>

    <ul class="grid grid-cols-1 gap-5 border-y border-slate-200 py-6 font-medium wrap-anywhere md:grid-cols-2">
        <li><span class="mb-1 block text-sm font-normal text-slate-500">ID</span><span>{{ $student->id }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Name</span><span>{{ $student->name }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Email</span><span>{{ $student->email }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Phone</span><span>{{ $student->phone }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Address</span><span>{{ $student->address }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Date of Birth</span><span>{{ $student->date_of_birth?->format('d M Y') }}</span></li>
        <li><span class="mb-1 block text-sm font-normal text-slate-500">Age</span><span>{{ $student->age ?? 'Not available' }}</span></li>
    </ul>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
        <a href="{{ route('students.edit', $student) }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700">Edit Student</a>
        <a href="{{ route('students.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50">← Back to Students</a>
    </div>
</div>
@endsection
