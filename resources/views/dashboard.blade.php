@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $breadcrumbs = ['Dashboard' => null];
    @endphp

    <div class="space-y-6">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat label="Total Employees" :value="$stats['total_employees']" color="indigo" icon="users" />
            <x-stat label="Active Employees" :value="$stats['active_employees']" color="emerald" icon="check" />
            <x-stat label="On Probation" :value="$stats['probation_employees']" color="amber" icon="user" />
            <x-stat label="Total Candidates" :value="$stats['total_candidates']" color="sky" icon="briefcase"
                hint="{{ $stats['new_candidates'] }} new" />
        </div>

        <x-card title="Welcome" subtitle="You are signed in as {{ auth()->user()->role?->name }}">
            <p class="text-sm text-slate-600">
                The dashboard widgets (Employees by Department/Gender/Status, recent activities) will be
                fully populated in Step 3 once Employee Management is wired up.
            </p>
        </x-card>
    </div>
@endsection
