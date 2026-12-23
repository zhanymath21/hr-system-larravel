<div class="flex items-center justify-between px-4 h-14 border-b border-emerald-900/50 bg-slate-900">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-semibold tracking-wide">
        <span
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-bold shadow-lg shadow-emerald-500/30">
            HR
        </span>
        <span class="text-white">HRMS</span>
    </a>
    <button class="md:hidden text-emerald-400/70 hover:text-emerald-300 transition"
        @click="mobileOpen=false">&times;</button>
</div>

<nav class="flex-1 overflow-y-auto px-2 py-4 space-y-1 text-sm bg-slate-900">

    @php
        $nav = [
            [
                'label' => 'Dashboard',
                'route' => 'dashboard',
                'pattern' => 'dashboard*',
                'perm' => 'employees.view',
                'icon' => 'home',
            ],
            [
                'label' => 'Employees',
                'route' => 'employees.index',
                'pattern' => 'employees*',
                'perm' => 'employees.view',
                'icon' => 'users',
                'children' => [
                    ['label' => 'All Employees', 'route' => 'employees.index'],
                    ['label' => 'Add Employee', 'route' => 'employees.create', 'perm' => 'employees.create'],
                    ['label' => 'Directory', 'route' => 'employees.directory'],
                ],
            ],
            [
                'label' => 'Recruitment',
                'route' => 'candidates.index',
                'pattern' => 'candidates*',
                'perm' => 'candidates.view',
                'icon' => 'briefcase',
                'children' => [
                    ['label' => 'Candidate Database', 'route' => 'candidates.index'],
                    ['label' => 'Add Candidate', 'route' => 'candidates.create', 'perm' => 'candidates.create'],
                    ['label' => 'Pipeline', 'route' => 'candidates.pipeline'],
                    ['label' => 'Interviews', 'route' => 'candidates.interviews.index'],
                ],
            ],
            [
                'label' => 'Organization',
                'route' => 'organization.companies.index',
                'pattern' => 'organization*',
                'perm' => 'organization.manage',
                'icon' => 'building',
                'children' => [
                    ['label' => 'Companies', 'route' => 'organization.companies.index'],
                    ['label' => 'Offices', 'route' => 'organization.offices.index'],
                    ['label' => 'Departments', 'route' => 'organization.departments.index'],
                    ['label' => 'Positions', 'route' => 'organization.positions.index'],
                    ['label' => 'Job Grades', 'route' => 'organization.job-grades.index'],
                ],
            ],
            [
                'label' => 'Inventory',
                'route' => 'inventory.assets.index',
                'pattern' => 'inventory*',
                'perm' => 'inventory.manage',
                'icon' => 'building',
                'children' => [
                    ['label' => 'All Assets', 'route' => 'inventory.assets.index'],
                    ['label' => 'Add Asset', 'route' => 'inventory.assets.create'],
                ],
            ],
            [
                'label' => 'Reports',
                'route' => 'reports.index',
                'pattern' => 'reports*',
                'perm' => 'reports.view',
                'icon' => 'chart',
            ],
            [
                'label' => 'Users',
                'route' => 'users.index',
                'pattern' => 'users*',
                'perm' => 'users.manage',
                'icon' => 'shield',
            ],
            [
                'label' => 'Activity Logs',
                'route' => 'activity-logs.index',
                'pattern' => 'activity-logs*',
                'perm' => 'activity_logs.view',
                'icon' => 'history',
            ],
            [
                'label' => 'Settings',
                'route' => 'settings.index',
                'pattern' => 'settings*',
                'perm' => 'users.manage',
                'icon' => 'cog',
            ],
        ];
    @endphp

    @foreach ($nav as $item)
        @if (auth()->user()->hasPermission($item['perm']))
            @php
                $active = request()->routeIs($item['pattern']);
                $hasChildren = !empty($item['children']);
                $hasRoute = \Illuminate\Support\Facades\Route::has($item['route']);
            @endphp

            @if ($hasChildren)
                <div x-data="{ open: {{ $active ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between rounded-lg px-3 py-2 transition
                                   {{ $active ? 'bg-emerald-600/20 text-emerald-300 border border-emerald-500/30' : 'text-slate-300 hover:bg-emerald-900/30 hover:text-emerald-200' }}">
                        <span class="flex items-center gap-2.5">
                            <x-icon name="{{ $item['icon'] }}" class="h-4 w-4 opacity-80" />
                            <span>{{ $item['label'] }}</span>
                        </span>
                        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 opacity-60 transition" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="3">
                            <path d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 ml-6 border-l border-emerald-800/50 pl-3 space-y-1">
                        @foreach ($item['children'] as $child)
                            @if (empty($child['perm']) || auth()->user()->hasPermission($child['perm']))
                                @if (\Illuminate\Support\Facades\Route::has($child['route']))
                                    <a href="{{ route($child['route']) }}"
                                        class="block rounded-md px-2 py-1.5 text-xs transition
                                              {{ request()->routeIs($child['route']) ? 'bg-emerald-600 text-white font-medium shadow-sm shadow-emerald-500/30' : 'text-slate-400 hover:text-emerald-200 hover:bg-emerald-900/30' }}">
                                        {{ $child['label'] }}
                                    </a>
                                @endif
                            @endif
                        @endforeach
                    </div>
                </div>
            @else
                @if ($hasRoute)
                    <a href="{{ route($item['route']) }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 transition
                              {{ $active ? 'bg-emerald-600 text-white shadow-sm shadow-emerald-500/30' : 'text-slate-300 hover:bg-emerald-900/30 hover:text-emerald-200' }}">
                        <x-icon name="{{ $item['icon'] }}" class="h-4 w-4 opacity-80" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endif
        @endif
    @endforeach
</nav>

<div class="border-t border-emerald-900/50 p-3 text-xs bg-slate-900">
    <div class="truncate text-slate-300 font-medium">{{ auth()->user()->name }}</div>
    <div class="truncate text-emerald-400/70">{{ auth()->user()->role?->name ?? 'No Role' }}</div>
</div>
