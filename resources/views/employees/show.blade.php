@extends('layouts.app')

@section('title', $employee->full_name)

@section('content')
    @php
        $tab = request('tab', 'profile');
        $tabs = [
            'profile' => ['label' => 'Profile', 'icon' => 'user'],
            'education' => [
                'label' => 'Education',
                'icon' => 'academic-cap',
                'count' => $employee->educations->count(),
            ],
            'experience' => [
                'label' => 'Work Experience',
                'icon' => 'briefcase',
                'count' => $employee->workExperiences->count(),
            ],
            'emergency' => [
                'label' => 'Emergency Contacts',
                'icon' => 'phone',
                'count' => $employee->emergencyContacts->count(),
            ],
            'dependents' => ['label' => 'Dependents', 'icon' => 'users', 'count' => $employee->dependents->count()],
            'documents' => [
                'label' => 'Documents',
                'icon' => 'document-text',
                'count' => $employee->documents->count(),
            ],
        ];
    @endphp

    {{-- ═══════════════════ BREADCRUMB ═══════════════════ --}}
    <nav class="flex items-center gap-1.5 text-sm text-slate-500 mb-4">
        <a href="{{ route('employees.index') }}" class="hover:text-emerald-700 transition-colors">Employees</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
        </svg>
        <span class="text-slate-800 font-medium truncate">{{ $employee->full_name }}</span>
    </nav>

    {{-- ═══════════════════ HERO HEADER ═══════════════════ --}}
    <div
        class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-white via-emerald-50/60 to-white shadow-lg shadow-emerald-500/5">
        {{-- decorative blobs --}}
        <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-emerald-200/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-teal-200/20 blur-3xl"></div>

        {{-- green accent stripe --}}
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 via-emerald-600 to-teal-600"></div>

        <div class="relative p-6 sm:p-7">
            <div class="flex flex-col lg:flex-row lg:items-center gap-5">
                {{-- Avatar --}}
                <div class="relative flex-shrink-0">
                    <div
                        class="h-20 w-20 sm:h-24 sm:w-24 rounded-2xl bg-gradient-to-br from-emerald-500 via-emerald-600 to-teal-600 text-white flex items-center justify-center text-3xl font-bold overflow-hidden shadow-lg shadow-emerald-500/30 ring-4 ring-white">
                        @if ($employee->profile_photo)
                            <img src="{{ route('employees.photo', $employee) }}" class="h-full w-full object-cover"
                                alt="">
                        @else
                            {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                        @endif
                    </div>
                    @if ($employee->employmentStatus)
                        @php
                            $statusColor = match ($employee->employmentStatus->code) {
                                'active' => 'bg-emerald-500 ring-emerald-50',
                                'probation' => 'bg-amber-500 ring-amber-50',
                                'resigned' => 'bg-sky-500 ring-sky-50',
                                'terminated' => 'bg-rose-500 ring-rose-50',
                                default => 'bg-slate-400 ring-slate-50',
                            };
                        @endphp
                        <span class="absolute -bottom-1 -right-1 h-5 w-5 rounded-full ring-4 {{ $statusColor }}"
                            title="{{ $employee->employmentStatus->name }}"></span>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 truncate">{{ $employee->full_name }}
                        </h1>
                        @if ($employee->employmentStatus)
                            <x-badge :color="match ($employee->employmentStatus->code) {
                                'active' => 'success',
                                'probation' => 'warning',
                                'resigned' => 'info',
                                'terminated' => 'danger',
                                default => 'slate',
                            }">{{ $employee->employmentStatus->name }}</x-badge>
                        @endif
                    </div>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-600">
                        <span
                            class="inline-flex items-center gap-1.5 font-mono text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-md text-xs font-semibold">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M7.5 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75h-1.5M7.5 3.75h9M7.5 3.75v2.25c0 .414.336.75.75.75h7.5a.75.75 0 00.75-.75V3.75M9 12h6M9 15.75h4.5" />
                            </svg>
                            {{ $employee->employee_id }}
                        </span>

                        @if ($employee->department)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 21h19.5M4.5 21V5.25A2.25 2.25 0 016.75 3h10.5a2.25 2.25 0 012.25 2.25V21M9 7.5h6M9 11.25h6M9 15h6" />
                                </svg>
                                {{ $employee->department->name }}
                            </span>
                        @endif

                        @if ($employee->position)
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20.25 14.15v4.098A2.25 2.25 0 0118 20.5h-1.5a2.25 2.25 0 01-2.25-2.25v-4.5a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25zM15.75 20.5H5.25a1.5 1.5 0 01-1.5-1.5V7.5a1.5 1.5 0 011.5-1.5h9.75a1.5 1.5 0 011.5 1.5v13z" />
                                </svg>
                                {{ $employee->position->name }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-wrap gap-2 lg:flex-shrink-0">
                    <x-btn href="{{ route('employees.print-application', $employee) }}" target="_blank" variant="secondary"
                        icon="file-text">
                        Print Application
                    </x-btn>
                    @can_perm('employees.edit')
                    <x-btn href="{{ route('employees.edit', $employee) }}" variant="secondary" icon="pencil">Edit</x-btn>
                    @endcan_perm
                    @can_perm('employees.delete')
                    <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                        onsubmit="return confirm('Delete this employee? This action soft-deletes the record.')">
                        @csrf @method('DELETE')
                        <x-btn type="submit" variant="danger" icon="trash">Delete</x-btn>
                    </form>
                    @endcan_perm
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════ TABS ═══════════════════ --}}
    <div class="mt-5 bg-white rounded-2xl border border-slate-200 shadow-sm">
        <div class="px-2 sm:px-3 pt-2">
            <nav class="flex gap-1 overflow-x-auto pb-0.5" style="scrollbar-width: thin;">
                @foreach ($tabs as $key => $meta)
                    @php $isActive = $tab === $key; @endphp
                    <a href="{{ route('employees.show', $employee) . '?tab=' . $key }}"
                        class="group relative inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 whitespace-nowrap
                              {{ $isActive
                                  ? 'bg-gradient-to-b from-emerald-50 to-white text-emerald-700 shadow-sm border border-emerald-100'
                                  : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50 border border-transparent' }}">
                        @if (!empty($meta['icon']))
                            <svg class="h-4 w-4 {{ $isActive ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' }} transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                @switch($meta['icon'])
                                    @case('user')
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    @break

                                    @case('academic-cap')
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4.26 10.147a60.436 60.436 0 00-.491 6.187A2.115 2.115 0 004.8 18.54a49.872 49.872 0 009.34 0 2.115 2.115 0 001.03-2.207 60.302 60.302 0 00-.49-6.187m-10.42 0a3.002 3.002 0 01-1.077-2.058 3 3 0 013-2.95 3 3 0 013 2.95 3.002 3.002 0 01-1.077 2.058m10.42 0a3.002 3.002 0 001.077-2.058 3 3 0 00-3-2.95 3 3 0 00-3 2.95 3.002 3.002 0 001.077 2.058m-10.42 0a51.563 51.563 0 0010.42 0" />
                                    @break

                                    @case('briefcase')
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20.25 14.15v4.098A2.25 2.25 0 0118 20.5h-1.5a2.25 2.25 0 01-2.25-2.25v-4.5a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25zM15.75 20.5H5.25a1.5 1.5 0 01-1.5-1.5V7.5a1.5 1.5 0 011.5-1.5h9.75a1.5 1.5 0 011.5 1.5v13z" />
                                    @break

                                    @case('phone')
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                    @break

                                    @case('users')
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                    @break

                                    @case('document-text')
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    @break
                                @endswitch
                            </svg>
                        @endif
                        <span>{{ $meta['label'] }}</span>
                        @if (isset($meta['count']))
                            <span
                                class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-semibold
                                         {{ $isActive ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 group-hover:bg-slate-200' }} transition-colors">
                                {{ $meta['count'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- subtle divider --}}
        <div class="h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

        {{-- Tab content --}}
        <div class="p-5 sm:p-6">
            @if ($tab === 'profile')
                @include('employees.tabs.profile')
            @elseif ($tab === 'education')
                @include('employees.tabs.education')
            @elseif ($tab === 'experience')
                @include('employees.tabs.experience')
            @elseif ($tab === 'emergency')
                @include('employees.tabs.emergency')
            @elseif ($tab === 'dependents')
                @include('employees.tabs.dependents')
            @elseif ($tab === 'documents')
                @include('employees.tabs.documents')
            @endif
        </div>
    </div>
@endsection
