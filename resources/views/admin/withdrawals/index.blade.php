@extends('layouts.admin')

@section('title', 'Withdrawals')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Withdrawal Requests</h2>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Requested At</th>
                <th>Processed At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($withdrawals as $withdrawal)
                <tr>
                    <td>{{ $withdrawal->id }}</td>
                    <td>{{ $withdrawal->user->name }} <br><small>{{ $withdrawal->user->email }}</small></td>
                    <td>{{ number_format($withdrawal->amount, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $withdrawal->status === 'approved' ? 'success' : ($withdrawal->status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($withdrawal->status) }}
                        </span>
                    </td>
                    <td>{{ $withdrawal->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $withdrawal->processed_at ? $withdrawal->processed_at->format('Y-m-d H:i') : '-' }}</td>
                    <td>
                        @if($withdrawal->status === 'pending')
                            {{-- زرار Approve --}}
                            <form action="{{ route('admin.withdrawals.approve', $withdrawal->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                            </form>

                            {{-- زرار Reject --}}
                            <form action="{{ route('admin.withdrawals.reject', $withdrawal->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        @else
                            <span>-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No withdrawal requests found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
