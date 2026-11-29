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

    {{-- Sidebar --}}
    <aside id="sidebar" class="sidebar p-3 d-flex flex-column">

        {{-- Brand and Desktop Toggle --}}
        <div class="d-flex align-items-center justify-content-between mb-4">

            <a href="{{ auth()->user()->role === 'manager'
                ? route('manager.dashboard')
                : route('requester.dashboard') }}"
               class="brand text-decoration-none">
                <span class="sidebar-text">FixFlow</span><span>.</span>
            </a>

            <button type="button"
                    id="desktopSidebarToggle"
                    class="sidebar-toggle d-none d-md-inline-flex"
                    title="Collapse sidebar"
                    aria-label="Collapse sidebar">
                <i class="bi bi-chevron-left"></i>
            </button>

        </div>

        {{-- Menu Heading --}}
        <div class="menu-heading small text-uppercase text-muted mb-2 sidebar-text">
            Main Menu
        </div>

        {{-- Manager Navigation --}}
        @if(auth()->user()->role === 'manager')

            <a href="{{ route('manager.dashboard') }}"
               class="nav-link-custom {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}"
               title="Dashboard">
                <i class="bi bi-grid-1x2"></i>
                <span class="sidebar-text">Dashboard</span>
            </a>

            <a href="{{ route('manager.properties.index') }}"
               class="nav-link-custom {{ request()->routeIs('manager.properties.*') ? 'active' : '' }}"
               title="Properties">
                <i class="bi bi-buildings"></i>
                <span class="sidebar-text">Properties</span>
            </a>

            <a href="{{ route('manager.requesters.index') }}"
               class="nav-link-custom {{ request()->routeIs('manager.requesters.*') ? 'active' : '' }}"
               title="Requesters">
                <i class="bi bi-people"></i>
                <span class="sidebar-text">Requesters</span>
            </a>

            <a href="{{ route('manager.maintenance-requests.index') }}"
               class="nav-link-custom {{ request()->routeIs('manager.maintenance-requests.*') ? 'active' : '' }}"
               title="Maintenance Requests">
                <i class="bi bi-tools"></i>
                <span class="sidebar-text">Maintenance Requests</span>
            </a>

            <a href="{{ route('manager.overdue-monitoring.index') }}"
               class="nav-link-custom {{ request()->routeIs('manager.overdue-monitoring.index.*') ? 'active' : '' }}"
               title="Overdue Monitoring">
                <i class="bi bi-clock-history"></i>
                <span class="sidebar-text">Overdue Monitoring</span>
            </a>
            

        {{-- Requester Navigation --}}
        @else

            <a href="{{ route('requester.dashboard') }}"
               class="nav-link-custom {{ request()->routeIs('requester.dashboard') ? 'active' : '' }}"
               title="Dashboard">
                <i class="bi bi-grid-1x2"></i>
                <span class="sidebar-text">Dashboard</span>
            </a>

            <a href="{{ route('requester.requests.create') }}"
               class="nav-link-custom {{ request()->routeIs('requester.requests.create') ? 'active' : '' }}"
               title="Submit Request">
                <i class="bi bi-plus-circle"></i>
                <span class="sidebar-text">Submit Request</span>
            </a>

            <a href="{{ route('requester.requests.index') }}"
            class="nav-link-custom {{ request()->routeIs('requester.requests.index') ? 'active' : '' }}">
                <i class="bi bi-list-check"></i>
                <span>My Requests</span>
            </a>

        @endif

        {{-- User Profile and Logout --}}
        <div class="mt-auto border-top pt-3">

            <div class="user-details mb-3">
                <div class="fw-semibold">
                    {{ auth()->user()->name }}
                </div>

                <div class="small text-muted">
                    {{ ucfirst(auth()->user()->role) }}
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="btn btn-outline-success w-100"
                        title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="sidebar-text">Logout</span>
                </button>
            </form>

        </div>

    </aside>

    {{-- Mobile Sidebar Overlay --}}
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    {{-- Main Content --}}
    <main class="main-content">

        <header class="topbar bg-white border-bottom px-4 py-3 d-flex align-items-center">

            {{-- Mobile Toggle --}}
            <button type="button"
                    id="mobileSidebarToggle"
                    class="sidebar-toggle d-md-none me-3"
                    aria-label="Open navigation">
                <i class="bi bi-list fs-4"></i>
            </button>

            {{-- Page Heading --}}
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
