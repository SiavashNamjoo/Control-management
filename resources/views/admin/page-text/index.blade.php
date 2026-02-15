@extends('layouts.admin')

@section('title', 'Page Text')
@section('page-title', 'Page Text')

@section('content')
<div class="card">
    <div class="card-header">Edit Page Text</div>
    <form action="{{ route('admin.page-text.update') }}" method="POST">
        @csrf
        @method('PUT')

        @foreach($fields as $section => $sectionFields)
            <div style="margin-bottom: 2rem;">
                <h3 style="font-size: 1rem; margin-bottom: 1rem; color: var(--text-muted);">{{ $section }}</h3>
                @foreach($sectionFields as $key => $label)
                    <div class="form-group">
                        <label for="text_{{ $key }}" class="form-label">{{ $label }}</label>
                        <textarea name="texts[{{ $key }}]" id="text_{{ $key }}" class="form-textarea" rows="2">{{ $settings[$key] ?? '' }}</textarea>
                    </div>
                @endforeach
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>
@endsection
