@extends('layouts.admin')

@section('title', 'Edit Role')
@section('page-title', 'Edit Role')

@section('content')
<div class="roles-edit">
    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" required>
        </div>
        <div>
            <label for="slug">Slug</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $role->slug) }}" required>
        </div>
        <div>
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ old('description', $role->description) }}</textarea>
        </div>
        <div>
            <label>Permissions</label>
            @foreach($permissions as $permission)
                <label>
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                        @checked($role->permissions->contains($permission))>
                    {{ $permission->name }}
                </label>
            @endforeach
        </div>
        <button type="submit">Update</button>
    </form>
</div>
@endsection
