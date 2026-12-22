@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card">
    <h1>Login</h1>

    @if($errors->any())
        <div class="error-box">
            <h3>Please fix the following errors:</h3>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors bg-blue-600 text-white hover:bg-blue-700 w-full">Login</button>
    </form>

    <p style="margin-top:1rem;">
        <a href="{{ route('register') }}">Don't have an account? Register</a>
    </p>
</div>
@endsection
