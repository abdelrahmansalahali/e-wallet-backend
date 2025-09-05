@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')
<div class="container mt-4">
    <h2>Notifications</h2>

    <ul class="list-group">
        @foreach($notifications as $n)
            <li class="list-group-item @if(is_null($n->read_at)) list-group-item-warning @endif">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $n->data['message'] ?? 'Notification' }}</strong>
                        <div class="small text-muted">Amount: {{ $n->data['amount'] ?? '-' }}</div>
                        <div class="small text-muted">Type: {{ $n->data['type'] ?? '-' }}</div>
                    </div>
                    <div>
                        @if(is_null($n->read_at))
                            <form action="{{ route('admin.notifications.read', $n->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-primary">Mark as read</button>
                            </form>
                        @else
                            <span class="badge bg-secondary">Read</span>
                        @endif
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</div>
@endsection
