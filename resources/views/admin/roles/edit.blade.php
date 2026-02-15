@extends('layouts.admin')

@section('title', 'Edit Role')
@section('page-title', 'Edit Role')

@section('content')
<div class="card">
    <div class="card-header">Edit Role</div>
    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $role->name) }}" required>
        </div>
        <div class="form-group">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" name="slug" id="slug" class="form-input" value="{{ old('slug', $role->slug) }}" required>
        </div>
        <div class="form-group">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-textarea" rows="2">{{ old('description', $role->description) }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Permissions</label>
            @foreach($permissions as $permission)
                <label class="login-remember" style="display: block; margin-bottom: 0.25rem;">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked($role->permissions->contains($permission))> {{ $permission->name }}
                </label>
            @endforeach
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
