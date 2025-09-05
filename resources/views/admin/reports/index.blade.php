@extends('layouts.admin')

@section('title', 'System Reports')

@section('content')
<div class="container mt-4">
    <h2>System Reports</h2>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text fs-4">{{ $totalUsers }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Wallets</h5>
                    <p class="card-text fs-4">{{ $totalWallets }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Transactions</h5>
                    <p class="card-text fs-4">{{ $totalTransactions }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card border-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Approved Topups</h5>
                    <p class="card-text fs-4">{{ number_format($totalTopups, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Approved Withdrawals</h5>
                    <p class="card-text fs-4">{{ number_format($totalWithdrawals, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card border-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Available Balance</h5>
                    <p class="card-text fs-4">{{ number_format($totalAvailable, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total On Hold Balance</h5>
                    <p class="card-text fs-4">{{ number_format($totalOnHold, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
