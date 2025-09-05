@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Top-up Requests</h2>

    {{-- رسائل التنبيه --}}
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
            @forelse($topups as $topup)
                <tr>
                    <td>{{ $topup->id }}</td>
                    <td>{{ $topup->user->name }} <br><small>{{ $topup->user->email }}</small></td>
                    <td>{{ number_format($topup->amount, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $topup->status === 'approved' ? 'success' : ($topup->status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($topup->status) }}
                        </span>
                    </td>
                    <td>{{ $topup->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $topup->processed_at ? $topup->processed_at->format('Y-m-d H:i') : '-' }}</td>
                    <td>
                        @if($topup->status === 'pending')
                            <form action="{{ route('admin.topups.approve', $topup->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="btn btn-success btn-sm">Approve</button>
                            </form>

                            <form action="{{ route('admin.topups.reject', $topup->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        @else
                            <span>-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No top-up requests found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
