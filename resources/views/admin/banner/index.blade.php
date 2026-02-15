@extends('layouts.admin')

@section('title', 'Home Banner')
@section('page-title', 'Home Banner')

@section('content')
<div class="card">
    <div class="card-header">Manage Home Page Banner</div>
    <form action="{{ route('admin.banner.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="banner_image" class="form-label">Banner Image</label>
            @if($banner['image'] && \Illuminate\Support\Facades\Storage::disk('public')->exists($banner['image']))
                <div style="margin-bottom: 0.75rem;">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($banner['image']) }}" alt="Banner" class="img-preview" style="max-height: 200px;">
                </div>
            @endif
            <input type="file" name="banner_image" id="banner_image" class="form-input" accept="image/*">
            <p class="form-hint">Max 2MB. Leave empty to keep current image.</p>
        </div>

        <div class="form-group">
            <label for="banner_title" class="form-label">Title</label>
            <input type="text" name="banner_title" id="banner_title" class="form-input" value="{{ $banner['title'] }}">
        </div>

        <div class="form-group">
            <label for="banner_subtitle" class="form-label">Subtitle</label>
            <textarea name="banner_subtitle" id="banner_subtitle" class="form-textarea" rows="2">{{ $banner['subtitle'] }}</textarea>
        </div>

        <div class="form-group">
            <label for="banner_cta_text" class="form-label">Button Text</label>
            <input type="text" name="banner_cta_text" id="banner_cta_text" class="form-input" value="{{ $banner['cta_text'] }}">
        </div>

        <div class="form-group">
            <label for="banner_cta_link" class="form-label">Button Link</label>
            <input type="text" name="banner_cta_link" id="banner_cta_link" class="form-input" value="{{ $banner['cta_link'] }}" placeholder="https://...">
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>
@endsection
