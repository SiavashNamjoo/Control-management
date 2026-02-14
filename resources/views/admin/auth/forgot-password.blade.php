@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
<div class="forgot-password-box">
    <h1>Forgot Password</h1>
    <form action="{{ route('admin.password.email') }}" method="POST">
        @csrf
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
        </div>
        <button type="submit">Send Reset Link</button>
    </form>
</div>
@endsection
