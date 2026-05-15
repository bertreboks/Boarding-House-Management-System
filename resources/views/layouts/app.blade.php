<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Boarding House Management System')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/unistay-logo.png') }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="secure-theme min-h-screen bg-slate-100 text-slate-900 antialiased">
    @auth
        @php
            $isAdmin = auth()->user()->isAdmin();
            $navLinks = $isAdmin
                ? [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
                    ['label' => 'Rooms', 'route' => 'admin.rooms.index', 'match' => 'admin.rooms.*'],
                    ['label' => 'Tenants', 'route' => 'admin.tenants.index', 'match' => 'admin.tenants.*'],
                    ['label' => 'Bills', 'route' => 'admin.bills.index', 'match' => 'admin.bills.*'],
                    ['label' => 'Payments', 'route' => 'admin.payments.index', 'match' => 'admin.payments.*'],
                    ['label' => 'Maintenance', 'route' => 'admin.maintenance-requests.index', 'match' => 'admin.maintenance-requests.*'],
                    ['label' => 'Reports', 'route' => 'admin.reports.index', 'match' => 'admin.reports.*'],
                    ['label' => 'Users', 'route' => 'admin.users.index', 'match' => 'admin.users.*'],
                ]
                : [
                    ['label' => 'Dashboard', 'route' => 'tenant.dashboard', 'match' => 'tenant.dashboard'],
                    ['label' => 'My Bills', 'route' => 'tenant.bills.index', 'match' => 'tenant.bills.*'],
                    ['label' => 'My Payments', 'route' => 'tenant.payments.index', 'match' => 'tenant.payments.*'],
                    ['label' => 'Maintenance', 'route' => 'tenant.maintenance-requests.index', 'match' => 'tenant.maintenance-requests.*'],
                ];
        @endphp

        <div class="min-h-screen lg:flex">
            <aside class="border-b border-slate-200 bg-white lg:fixed lg:inset-y-0 lg:w-72 lg:border-b-0 lg:border-r">
                <div class="flex h-full flex-col">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <a href="{{ route('dashboard') }}" class="brand-mark block">
                            <img src="{{ asset('images/unistay-logo.png') }}" alt="UniStay logo" class="brand-logo sidebar-logo w-full object-contain">
                        </a>
                        <p class="mt-1 text-xs uppercase tracking-wide text-slate-500">Group 5 Final Project</p>
                        <div class="mt-4 rounded-md border border-slate-200 bg-slate-50 px-3 py-2">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Secure Role Access</p>
                            <p class="mt-1 text-sm font-semibold text-slate-950">{{ ucfirst(auth()->user()->role) }} workspace</p>
                        </div>
                    </div>

                    <nav class="flex gap-2 overflow-x-auto px-4 py-4 lg:flex-1 lg:flex-col lg:overflow-visible">
                        @foreach ($navLinks as $link)
                            <a href="{{ route($link['route']) }}"
                                class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs($link['match']) ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="border-t border-slate-200 px-6 py-4">
                        <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs uppercase tracking-wide text-slate-500">{{ auth()->user()->role }}</p>
                        <form action="{{ route('logout') }}" method="POST" class="mt-3">
                            @csrf
                            <button class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <main class="flex-1 lg:ml-72">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <header class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-slate-950">@yield('page-title', 'Dashboard')</h1>
                            @hasSection('page-subtitle')
                                <p class="mt-1 text-sm text-slate-600">@yield('page-subtitle')</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @yield('page-actions')
                        </div>
                    </header>

                    <div class="mb-5 space-y-3">
                        @include('partials.flash')
                    </div>

                    @yield('content')
                </div>
            </main>
        </div>
    @else
        <main>
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    @endauth
</body>
</html>
