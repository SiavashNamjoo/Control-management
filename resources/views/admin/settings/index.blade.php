@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="card">
    <div class="card-header">General Settings</div>
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="site_name" class="form-label">Site Name</label>
            <input type="text" name="settings[site_name]" id="site_name" class="form-input" value="{{ $settings['site_name'] ?? '' }}">
        </div>
        <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>
</div>
@endsection
