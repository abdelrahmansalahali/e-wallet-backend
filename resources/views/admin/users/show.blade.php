@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="container mt-4">
    <h2>User Details</h2>

    <div class="card p-3 mb-4">
        <h5>{{ $user->name }} (ID: {{ $user->id }})</h5>
        <p>Email: {{ $user->email }}</p>
        <p>Registered At: {{ $user->created_at->format('Y-m-d H:i') }}</p>
        <p>
            Wallet:<br>
            Available: <strong>{{ number_format($user->wallet->balance_available ?? 0, 2) }}</strong><br>
            On Hold: <strong>{{ number_format($user->wallet->balance_on_hold ?? 0, 2) }}</strong>
        </p>
    </div>

    <h4>Transactions</h4>
    <table class="table table-sm table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($user->transactions as $tx)
                <tr>
                    <td>{{ $tx->id }}</td>
                    <td>{{ ucfirst($tx->type) }}</td>
                    <td>{{ number_format($tx->amount, 2) }}</td>
                    <td>{{ ucfirst($tx->status) }}</td>
                    <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No transactions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
