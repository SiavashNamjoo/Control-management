@extends('layouts.admin')

@section('title', 'Logo & Brand Colors')
@section('page-title', 'Logo & Brand Colors')

@section('content')
<div class="card">
    <div class="card-header">Branding</div>
    <form action="{{ route('admin.branding.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="logo" class="form-label">Logo</label>
            @if($logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($logo))
                <div style="margin-bottom: 0.75rem;">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($logo) }}" alt="Logo" class="img-preview">
                </div>
            @endif
            <input type="file" name="logo" id="logo" class="form-input" accept="image/*">
            <p class="form-hint">Max 2MB. Leave empty to keep current logo.</p>
        </div>

        <div class="form-group">
            <label for="primary_color" class="form-label">Primary Color</label>
            <div class="form-color-wrap">
                <input type="color" id="primary_color_picker" value="{{ $primaryColor }}" title="Pick color">
                <input type="text" name="primary_color" id="primary_color" value="{{ $primaryColor }}" class="form-input" style="max-width: 120px;" placeholder="#6366f1">
            </div>
        </div>

        <div class="form-group">
            <label for="secondary_color" class="form-label">Secondary Color</label>
            <div class="form-color-wrap">
                <input type="color" id="secondary_color_picker" value="{{ $secondaryColor }}" title="Pick color">
                <input type="text" name="secondary_color" id="secondary_color" value="{{ $secondaryColor }}" class="form-input" style="max-width: 120px;" placeholder="#8b5cf6">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>
<script>
document.getElementById('primary_color_picker').addEventListener('input', function(e) {
    document.getElementById('primary_color').value = e.target.value;
});
document.getElementById('primary_color').addEventListener('input', function(e) {
    if (/^#[0-9A-Fa-f]{6}$/.test(e.target.value)) {
        document.getElementById('primary_color_picker').value = e.target.value;
    }
});
document.getElementById('secondary_color_picker').addEventListener('input', function(e) {
    document.getElementById('secondary_color').value = e.target.value;
});
document.getElementById('secondary_color').addEventListener('input', function(e) {
    if (/^#[0-9A-Fa-f]{6}$/.test(e.target.value)) {
        document.getElementById('secondary_color_picker').value = e.target.value;
    }
});
</script>
@endsection
