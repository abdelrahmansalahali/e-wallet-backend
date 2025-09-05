@extends('layouts.admin')

@section('title', 'Wallets')

@section('content')
<div class="container mt-4">
    <h2>Wallets List</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Available Balance</th>
                <th>On Hold Balance</th>
                <th>Last Update</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($wallets as $wallet)
                <tr>
                    <td>{{ $wallet->id }}</td>
                    <td>
                        {{ $wallet->user->name }} <br>
                        <small>{{ $wallet->user->email }}</small>
                    </td>
                    <td>{{ number_format($wallet->balance_available, 2) }}</td>
                    <td>{{ number_format($wallet->balance_on_hold, 2) }}</td>
                    <td>{{ $wallet->updated_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.wallets.show', $wallet->id) }}" class="btn btn-info btn-sm">Details</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No wallets found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $wallets->links() }}
</div>
@endsection
