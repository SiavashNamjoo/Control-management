@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<div class="card">
    <div class="card-header">Edit Product</div>
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-input" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-textarea" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="price" class="form-label">Price</label>
            <input type="number" name="price" id="price" class="form-input" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="form-group">
            <label for="image" class="form-label">Image</label>
            @if($product->image)
                <div style="margin-bottom: 0.75rem;">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}" alt="" class="img-preview">
                </div>
            @endif
            <input type="file" name="image" id="image" class="form-input" accept="image/*">
            <p class="form-hint">Leave empty to keep current image.</p>
        </div>

        <div class="form-group">
            <label class="login-remember">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}> Active
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
