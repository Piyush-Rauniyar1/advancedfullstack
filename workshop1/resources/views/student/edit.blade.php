@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="mx-auto w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Edit Student</h1>

    <form class="space-y-5" action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <x-form-input label="Name" name="name" type="text" :value="old('name', $student->name)" />

        <x-form-input label="Email" name="email" type="email" :value="old('email', $student->email)" />

        <x-form-input label="Phone" name="phone" type="text" :value="old('phone', $student->phone)" />

        <x-form-textarea label="Address" name="address">{{ old('address', $student->address) }}</x-form-textarea>

        <x-form-input label="Date of Birth" name="date_of_birth" type="date" :value="old('date_of_birth', $student->date_of_birth?->format('Y-m-d'))" />

        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700">Update Student</button>
            <a href="{{ route('students.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50">← Back to Students</a>
        </div>
    </form>
</div>
@endsection
