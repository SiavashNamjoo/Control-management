@extends('layouts.admin')

@section('title', 'Create Role')
@section('page-title', 'Create Role')

@section('content')
<div class="card">
    <div class="card-header">Create Role</div>
    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-input" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" name="slug" id="slug" class="form-input" value="{{ old('slug') }}" required>
        </div>
        <div class="form-group">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-textarea" rows="2">{{ old('description') }}</textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Permissions</label>
            @foreach($permissions as $permission)
                <label class="login-remember" style="display: block; margin-bottom: 0.25rem;">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"> {{ $permission->name }}
                </label>
            @endforeach
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
