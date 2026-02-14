@extends('layouts.admin')

@section('title', 'Create Role')
@section('page-title', 'Create Role')

@section('content')
<div class="roles-create">
    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label for="slug">Slug</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug') }}" required>
        </div>
        <div>
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ old('description') }}</textarea>
        </div>
        <div>
            <label>Permissions</label>
            @foreach($permissions as $permission)
                <label>
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}">
                    {{ $permission->name }}
                </label>
            @endforeach
        </div>
        <button type="submit">Create</button>
    </form>
</div>
@endsection
