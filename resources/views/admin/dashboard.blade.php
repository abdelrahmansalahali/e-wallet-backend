<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Panel</a>
        <form action="{{ route('admin.logout') }}" method="POST" class="d-flex ms-auto">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-5">
    <h1 class="mb-4">Welcome, {{ auth('admin')->user()->name }}</h1>

    {{-- Quick stats --}}
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm p-3 text-center">
                <h5>Total Users</h5>
                <p class="display-6">{{ \App\Models\User::count() }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3 text-center">
                <h5>Pending Top-ups</h5>
                <p class="display-6 text-warning">{{ \App\Models\Topup::where('status','pending')->count() }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3 text-center">
                <h5>Pending Withdrawals</h5>
                <p class="display-6 text-danger">{{ \App\Models\Withdrawal::where('status','pending')->count() }}</p>
            </div>
        </div>
    </div>

    {{-- Quick links --}}
    <div class="list-group">
        <a href="{{ route('admin.topups.index') }}" class="list-group-item list-group-item-action">
            Manage Top-ups
        </a>
        <a href="{{ route('admin.withdrawals.index') }}" class="list-group-item list-group-item-action">
            Manage Withdrawals
        </a>
    </div>
</div>

</body>
</html>
