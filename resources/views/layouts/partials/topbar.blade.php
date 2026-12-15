<header class="h-14 bg-white border-b border-slate-200 flex items-center gap-3 px-4 sm:px-6 lg:px-8">
    <button class="md:hidden text-slate-500" @click="mobileOpen=true">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <h1 class="text-sm font-semibold text-slate-700 truncate">
        @yield('title', 'Dashboard')
    </h1>

    <div class="ml-auto flex items-center gap-3">
        <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
            @csrf
            <button class="text-xs text-slate-500 hover:text-slate-800">Sign out</button>
        </form>

        <a href="{{ route('profile.edit') }}"
            class="flex items-center gap-2 rounded-full pl-1 pr-3 py-1 hover:bg-slate-100">
            <span
                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 font-semibold text-sm">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </span>
            <span class="hidden sm:flex flex-col text-left leading-tight">
                <span class="text-xs font-semibold text-slate-700">{{ auth()->user()->name }}</span>
                <span class="text-[10px] text-slate-500">{{ auth()->user()->role?->name }}</span>
            </span>
        </a>
    </div>
</header>
