@extends('layouts.admin')

@section('title', 'Backups')
@section('page-title', 'Backups')

@section('content')
<div class="page-header">
    <div></div>
    <form action="{{ route('admin.backups.store') }}" method="POST" style="display:inline">
        @csrf
        <button type="submit" class="btn btn-primary">Create Backup</button>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Filename</th>
                    <th>Size</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($backups as $backup)
                    <tr>
                        <td>{{ $backup->filename }}</td>
                        <td>{{ number_format($backup->size / 1024, 2) }} KB</td>
                        <td>{{ $backup->created_at->format('M j, Y') }}</td>
                        <td class="table-actions">
                            <form action="{{ route('admin.backups.destroy', $backup) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this backup?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
