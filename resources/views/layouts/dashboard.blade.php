
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | FixFlow</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="d-flex min-vh-100">

    <!-- Sidebar -->
    <aside class="sidebar p-3 d-flex flex-column">

        <a href="{{ auth()->user()->role === 'manager'
            ? route('manager.dashboard')
            : route('requester.dashboard') }}"
           class="brand text-decoration-none mb-4">
            FixFlow<span>.</span>
        </a>

        <div class="small text-uppercase text-muted mb-2">
            Main Menu
        </div>

        @if(auth()->user()->role === 'manager')

            <a href="{{ route('manager.dashboard') }}"
               class="nav-link-custom">
                Dashboard
            </a>

            <a href="#" class="nav-link-custom">
                Properties
            </a>

            <a href="#" class="nav-link-custom">
                Requesters
            </a>

            <a href="#" class="nav-link-custom">
                Maintenance Requests
            </a>

            <a href="#" class="nav-link-custom">
                Overdue Monitoring
            </a>

        @else

            <a href="{{ route('requester.dashboard') }}"
               class="nav-link-custom">
                Dashboard
            </a>

            <a href="#" class="nav-link-custom">
                Submit Request
            </a>

            <a href="#" class="nav-link-custom">
                My Requests
            </a>

        @endif

        <div class="mt-auto border-top pt-3">

            <div class="fw-semibold">
                {{ auth()->user()->name }}
            </div>

            <div class="small text-muted mb-3">
                {{ ucfirst(auth()->user()->role) }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="btn btn-outline-success w-100">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1">

        <header class="topbar bg-white border-bottom px-4 py-3">
            <div class="fw-semibold">
                @yield('page-heading', 'Dashboard')
            </div>
        </header>

        <div class="container-fluid p-4">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>
