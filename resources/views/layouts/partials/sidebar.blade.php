<div class="flex items-center justify-between px-4 h-14 border-b border-slate-800">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-semibold tracking-wide">
        <span
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white font-bold">HR</span>
        <span>HRMS</span>
    </a>
    <button class="md:hidden text-slate-400" @click="mobileOpen=false">&times;</button>
</div>

<nav class="flex-1 overflow-y-auto px-2 py-4 space-y-1 text-sm">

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
                                   {{ $active ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span class="flex items-center gap-2.5">
                            <x-icon name="{{ $item['icon'] }}" class="h-4 w-4 opacity-80" />
                            <span>{{ $item['label'] }}</span>
                        </span>
                        <svg :class="open ? 'rotate-90' : ''" class="h-3 w-3 opacity-60 transition" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="3">
                            <path d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-1 ml-6 border-l border-slate-700 pl-3 space-y-1">
                        @foreach ($item['children'] as $child)
                            @if (empty($child['perm']) || auth()->user()->hasPermission($child['perm']))
                                @if (\Illuminate\Support\Facades\Route::has($child['route']))
                                    <a href="{{ route($child['route']) }}"
                                        class="block rounded-md px-2 py-1.5 text-xs transition
                                              {{ request()->routeIs($child['route']) ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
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
                              {{ $active ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <x-icon name="{{ $item['icon'] }}" class="h-4 w-4 opacity-80" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endif
        @endif
    @endforeach
</nav>

<div class="border-t border-slate-800 p-3 text-xs text-slate-500">
    <div class="truncate">{{ auth()->user()->name }}</div>
    <div class="truncate text-slate-600">{{ auth()->user()->role?->name ?? 'No Role' }}</div>
</div>
