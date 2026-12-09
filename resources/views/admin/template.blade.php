<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css" rel="stylesheet">
    <style>
        :root {
            --navbar-height: 72px;
            --sidebar-width: 250px;
        }
        body {
            background-color: #f8f9fa;
        }
        .admin-sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: var(--navbar-height);   
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 20px 0;
            background-color: #212529;
            color: #fff;
            overflow-y: auto;
        }
        .admin-sidebar .nav-link {
            color: #fff;
            padding: 10px 20px;
        }
        .admin-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .admin-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--navbar-height);   
            padding: 30px;
        }
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                top: var(--navbar-height);
                height: auto;
            }
            .admin-content {
                margin-left: 0;
                margin-top: var(--navbar-height);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning fixed-top shadow-sm px-3"
         style="height: var(--navbar-height);">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/mevhigh.png') }}" alt="Logo" height="45">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()?->name ?? 'Admin' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li class="dropdown-item-text text-muted">
                            <small>{{ Auth::user()?->email }}</small>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="admin-sidebar shadow">
        <h4 class="text-center fw-bold text-white pb-3 border-bottom border-secondary">Admin panel</h4>
        <ul class="nav flex-column mb-1">
            <li class="nav-item mb-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item mb-1">
                <a href="{{ route('admin.collections.index') }}" class="nav-link">Data Koleksi NFT</a>
            </li>
            <li class="nav-item mb-1">
                <a href="{{ route('admin.users') }}" class="nav-link">Data Users</a>
            </li>
        </ul>
    </div>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom bg-white p-3 rounded shadow-sm">
            <h3 class="fw-bold mb-0">Dashboard</h3>
            <span class="text-muted fw-semibold">Hallo, {{ Auth::user()?->name ?? 'Admin' }}</span>
        </div>
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
    @yield('scripts')
</body>
</html>