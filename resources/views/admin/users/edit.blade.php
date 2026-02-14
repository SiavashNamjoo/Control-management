@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="users-edit">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div>
            <label for="password">Password (leave blank to keep)</label>
            <input type="password" name="password" id="password">
        </div>
        <div>
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation">
        </div>
        <div>
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="active" @selected($user->status?->value === 'active')>Active</option>
                <option value="inactive" @selected($user->status?->value === 'inactive')>Inactive</option>
            </select>
        </div>
        <button type="submit">Update</button>
    </form>
</div>
@endsection
