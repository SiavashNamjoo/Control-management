@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="login-box">
    <h1>Admin Login</h1>
    <form action="{{ route('admin.login') }}" method="POST">
        @csrf
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div>
            <label>
                <input type="checkbox" name="remember"> Remember me
            </label>
        </div>
        <button type="submit">Login</button>
    </form>
</div>
@endsection
