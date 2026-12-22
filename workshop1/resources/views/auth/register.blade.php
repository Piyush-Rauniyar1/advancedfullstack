@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="mx-auto w-full my-auto max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Register</h1>

    <form class="space-y-5" action="{{ route('register') }}" method="POST">
        @csrf

        <x-form-input label="Name" name="name" type="text" :value="old('name')" required />

        <x-form-input label="Email" name="email" type="email" :value="old('email')" required />

        <x-form-input label="Password" name="password" type="password" required />

        <x-form-input label="Confirm Password" name="password_confirmation" type="password" required />

        <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700 w-full">Register</button>
    </form>

    <p class="mt-5 text-center text-sm">
        <a class="font-medium text-blue-700 hover:underline" href="{{ route('login') }}">Already have an account? Login</a>
    </p>
</div>
@endsection
