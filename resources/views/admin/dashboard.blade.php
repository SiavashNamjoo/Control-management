@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Products</div>
        <div class="stat-value">{{ $productCount ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Unread Contacts</div>
        <div class="stat-value">{{ $unreadContactsCount ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Contacts</div>
        <div class="stat-value">{{ $totalContactsCount ?? 0 }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">Welcome</div>
    <div class="card-body">
        <p>Welcome to the Control Management Panel. Use the sidebar to manage your content, branding, products, and contacts.</p>
    </div>
</div>
@endsection
