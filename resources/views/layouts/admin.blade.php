<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Panel</a>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-flex ms-auto">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
        @auth('admin')
    @php $unread = auth('admin')->user()->unreadNotifications->count(); @endphp
    <div class="ms-3 dropdown">
        <a class="btn btn-outline-light btn-sm dropdown-toggle" href="#" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            Notifications <span class="badge bg-danger">{{ $unread }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown" style="min-width: 300px;">
            @foreach(auth('admin')->user()->unreadNotifications->take(5) as $n)
                <li class="px-3 py-2">
                    <div>
                        <strong>{{ $n->data['message'] ?? 'New notification' }}</strong>
                        <div class="small text-muted">{{ $n->created_at->diffForHumans() }}</div>
                        <form action="{{ route('admin.notifications.read', $n->id) }}" method="POST" class="mt-1">
                            @csrf
                            <button class="btn btn-sm btn-link">Mark as read</button>
                        </form>
                    </div>
                </li>
                <li><hr class="dropdown-divider"></li>
            @endforeach
            <li><a class="dropdown-item text-center" href="{{ route('admin.notifications.index') }}">Show all</a></li>
        </ul>
    </div>
@endauth

    </nav>

    {{-- Main Content --}}
    <main class="container py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
