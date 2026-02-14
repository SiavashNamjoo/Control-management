@extends('layouts.admin')

@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<div class="users-show">
    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Status:</strong> {{ $user->status?->value ?? $user->status }}</p>
    <a href="{{ route('admin.users.edit', $user) }}">Edit</a>
</div>
@endsection
