<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TicketOwl - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/Logo.png') }}">
</head>
<body>
    <header>
        <div>
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('assets/img/Logo.png') }}" alt="Logo" class="logo_header"/>
            </a>
            <nav>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                </form>
            </nav>
        </div>
    </header>

    <div class="container">
        <aside class="sidebar">
            <a href="{{ route('dashboard') }}" style="{{ request()->routeIs('dashboard') ? 'background-color: black;' : '' }}">Dashboard</a>
            <a href="{{ route('projects.list') }}" style="{{ request()->routeIs('projects.*') ? 'background-color: black;' : '' }}">Project List</a>
            <a href="{{ route('tickets.list') }}" style="{{ request()->routeIs('tickets.*') ? 'background-color: black;' : '' }}">Ticket List</a>
            @if (auth()->user()->role === 'admin')
            <a href="{{ route('clients.list') }}" style="{{ request()->routeIs('clients.*') ? 'background-color: black;' : '' }}">Clients</a>
            @endif
            <a href="{{ route('profile.edit') }}" style="{{ request()->routeIs('profile.*') ? 'background-color: black;' : '' }}">Profile</a>
        </aside>

        <div class="mainWindow">
            @yield('content')
        </div>
    </div>
    @yield('js-import')
</body>
</html>
