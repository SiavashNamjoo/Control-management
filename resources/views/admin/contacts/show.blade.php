@extends('layouts.admin')

@section('title', 'Contact')
@section('page-title', 'Contact')

@section('content')
<div class="card">
    <div class="card-header">From {{ $contact->name }}</div>
    <div class="card-body">
        <p><strong>Email:</strong> <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
        @if($contact->phone)
            <p><strong>Phone:</strong> {{ $contact->phone }}</p>
        @endif
        @if($contact->subject)
            <p><strong>Subject:</strong> {{ $contact->subject }}</p>
        @endif
        <p><strong>Date:</strong> {{ $contact->created_at->format('M j, Y g:i A') }}</p>
        <hr style="margin: 1rem 0; border: none; border-top: 1px solid var(--border-color);">
        <p><strong>Message:</strong></p>
        <p>{{ $contact->message }}</p>
    </div>
</div>
<a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">Back to Contacts</a>
@endsection
