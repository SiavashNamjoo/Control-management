@extends('layouts.admin')

@section('title', 'Product')
@section('page-title', 'Product')

@section('content')
<div class="card">
    <div class="card-header">{{ $product->name }}</div>
    <div class="card-body">
        @if($product->image)
            <div style="margin-bottom: 1rem;">
                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image) }}" alt="" class="img-preview">
            </div>
        @endif
        <p><strong>Description:</strong> {{ $product->description ?? '—' }}</p>
        <p><strong>Price:</strong> {{ number_format($product->price, 2) }}</p>
        <p><strong>Status:</strong> {{ $product->is_active ? 'Active' : 'Inactive' }}</p>
    </div>
</div>
<a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">Edit</a>
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
@endsection
