@extends('layouts.admin')

@section('title', 'Contacts')
@section('page-title', 'Contacts')

@section('content')
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Read</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $contact)
                    <tr style="{{ !$contact->read ? 'font-weight: 500;' : '' }}">
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->subject ?? '—' }}</td>
                        <td>{{ $contact->created_at->format('M j, Y') }}</td>
                        <td>{{ $contact->read ? 'Yes' : 'No' }}</td>
                        <td class="table-actions">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-secondary btn-sm">View</a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this contact?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">No contacts yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $contacts->links() }}
</div>
@endsection
