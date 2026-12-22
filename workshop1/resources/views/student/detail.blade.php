@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="card" style="max-width:600px;">
    <h1>Student Details</h1>

    <ul class="detail-list">
        <li><span class="key">ID</span><span>{{ $student->id }}</span></li>
        <li><span class="key">Name</span><span>{{ $student->name }}</span></li>
        <li><span class="key">Email</span><span>{{ $student->email }}</span></li>
        <li><span class="key">Phone</span><span>{{ $student->phone }}</span></li>
        <li><span class="key">Address</span><span>{{ $student->address }}</span></li>
        <li><span class="key">Date of Birth</span><span>{{ $student->date_of_birth?->format('d M Y') }}</span></li>
        <li><span class="key">Age</span><span>{{ $student->age ?? 'Not available' }}</span></li>
    </ul>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
        <a href="{{ route('students.edit', $student) }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700">Edit Student</a>
        <a href="{{ route('students.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50">← Back to Students</a>
    </div>
</div>
@endsection
