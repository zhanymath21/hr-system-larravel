@extends('layouts.app')

@section('title', $employee->full_name)

@section('content')
    @php
        $breadcrumbs = [
            'Employees' => route('employees.index'),
            $employee->full_name => null,
        ];
        $tab = request('tab', 'profile');
    @endphp

    {{-- Header --}}
    <div
        class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4">
        <div
            class="h-16 w-16 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl font-bold overflow-hidden">
            @if ($employee->profile_photo)
                <img src="{{ route('employees.photo', $employee) }}" class="h-full w-full object-cover" alt="">
            @else
                {{ strtoupper(substr($employee->full_name, 0, 1)) }}
            @endif
        </div>
        <div class="flex-1">
            <h2 class="text-lg font-semibold text-slate-800">{{ $employee->full_name }}</h2>
            <div class="text-xs text-slate-500 space-x-2">
                <span class="font-mono">{{ $employee->employee_id }}</span>
                @if ($employee->department)
                    <span>· {{ $employee->department->name }}</span>
                @endif
                @if ($employee->position)
                    <span>· {{ $employee->position->name }}</span>
                @endif
            </div>
            @if ($employee->employmentStatus)
                <div class="mt-1"><x-badge :color="match ($employee->employmentStatus->code) {
                    'active' => 'success',
                    'probation' => 'warning',
                    'resigned' => 'info',
                    'terminated' => 'danger',
                    default => 'slate',
                }">{{ $employee->employmentStatus->name }}</x-badge></div>
            @endif
        </div>
        <div class="flex gap-2">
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

    {{-- Tabs --}}
    @php
        $tabs = [
            'profile' => 'Profile',
            'education' => 'Education (' . $employee->educations->count() . ')',
            'experience' => 'Work Experience (' . $employee->workExperiences->count() . ')',
            'emergency' => 'Emergency Contacts (' . $employee->emergencyContacts->count() . ')',
            'dependents' => 'Dependents (' . $employee->dependents->count() . ')',
            'documents' => 'Documents (' . $employee->documents->count() . ')',
        ];
    @endphp
    <div class="mt-4 border-b border-slate-200 flex gap-1 overflow-x-auto">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('employees.show', $employee) . '?tab=' . $key }}"
                class="px-4 py-2 text-sm whitespace-nowrap border-b-2 -mb-px
                      {{ $tab === $key ? 'border-indigo-600 text-indigo-600 font-medium' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="mt-4">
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
@endsection
