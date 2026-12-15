<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'HRMS') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-slate-100 font-sans text-slate-800 antialiased">

    <div x-data="{ mobileOpen: false, sidebarCollapsed: false }" class="flex h-full">

        {{-- Sidebar --}}
        <aside class="hidden md:flex md:flex-col md:w-64 md:shrink-0 bg-slate-900 text-slate-100"
            :class="sidebarCollapsed ? 'md:w-16' : 'md:w-64'">
            @include('layouts.partials.sidebar')
        </aside>

        {{-- Mobile drawer --}}
        <div x-show="mobileOpen" x-cloak class="fixed inset-0 z-40 md:hidden">
            <div class="absolute inset-0 bg-slate-900/50" @click="mobileOpen=false"></div>
            <aside class="absolute inset-y-0 left-0 w-64 bg-slate-900 text-slate-100 flex flex-col">
                @include('layouts.partials.sidebar')
            </aside>
        </div>

        {{-- Main --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- Topbar --}}
            @include('layouts.partials.topbar')

            {{-- Breadcrumbs --}}
            <div class="px-4 sm:px-6 lg:px-8 pt-4">
                <nav class="text-sm text-slate-500">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-700">Home</a>
                    @foreach ($breadcrumbs ?? [] as $label => $url)
                        <span class="mx-1">/</span>
                        @if ($url)
                            <a href="{{ $url }}" class="hover:text-slate-700">{{ $label }}</a>
                        @else
                            <span class="text-slate-700 font-medium">{{ $label }}</span>
                        @endif
                    @endforeach
                </nav>
            </div>

            {{-- Main content --}}
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
                @if (session('success'))
                    <x-alert type="success" class="mb-4">{{ session('success') }}</x-alert>
                @endif
                @if (session('error'))
                    <x-alert type="error" class="mb-4">{{ session('error') }}</x-alert>
                @endif
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="px-4 sm:px-6 lg:px-8 py-3 text-xs text-slate-400 border-t border-slate-200">
                &copy; {{ now()->year }} {{ config('app.name', 'HRMS') }} — All rights reserved.
            </footer>
        </div>
    </div>

</body>

</html>
