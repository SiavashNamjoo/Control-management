@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="settings-index">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="site_name">Site Name</label>
            <input type="text" name="settings[site_name]" id="site_name" value="{{ $settings['site_name'] ?? '' }}">
        </div>
        <button type="submit">Save Settings</button>
    </form>
</div>
@endsection
