@extends('layouts.admin')

@section('title', 'Wallet Details')

@section('content')
<div class="container mt-4">
    <h2>Wallet Details</h2>

    <div class="card p-3 mb-4">
        <h5>User: {{ $wallet->user->name }} (ID: {{ $wallet->user->id }})</h5>
        <p>Email: {{ $wallet->user->email }}</p>
        <p>
            <strong>Available Balance:</strong> {{ number_format($wallet->balance_available, 2) }} <br>
            <strong>On Hold Balance:</strong> {{ number_format($wallet->balance_on_hold, 2) }}
        </p>
        <p>Last Updated: {{ $wallet->updated_at->format('Y-m-d H:i') }}</p>
    </div>

    <h4>Transactions</h4>
    <table class="table table-sm table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Meta</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($wallet->transactions as $tx)
                <tr>
                    <td>{{ $tx->id }}</td>
                    <td>{{ ucfirst($tx->type) }}</td>
                    <td>{{ number_format($tx->amount, 2) }}</td>
                    <td>{{ ucfirst($tx->status) }}</td>
                    <td><pre>{{ json_encode($tx->meta, JSON_PRETTY_PRINT) }}</pre></td>
                    <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No transactions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
