@extends('layouts.admin')

@section('title', 'Backups')
@section('page-title', 'Backups')

@section('content')
<div class="backups-index">
    <form action="{{ route('admin.backups.store') }}" method="POST" style="margin-bottom: 1rem">
        @csrf
        <button type="submit">Create Backup</button>
    </form>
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
                    <td>{{ $backup->created_at }}</td>
                    <td>
                        <form action="{{ route('admin.backups.destroy', $backup) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
