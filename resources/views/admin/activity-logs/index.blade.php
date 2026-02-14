@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')

@section('content')
<div class="activity-logs-index">
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Action</th>
                <th>Route</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ $log->user?->name }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->route }}</td>
                    <td>{{ $log->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $logs->links() }}
</div>
@endsection
