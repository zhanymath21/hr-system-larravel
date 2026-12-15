@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    @php $breadcrumbs = ['Employees' => null]; @endphp

    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">All Employees</h2>
            <p class="text-xs text-slate-500">{{ $employees->total() }} record(s)</p>
        </div>
        @can_perm('employees.create')
        <x-btn href="{{ route('employees.create') }}" icon="plus">Add Employee</x-btn>
        @endcan_perm
    </div>

    <x-card :padding="'p-0'">
        <form method="GET" class="p-4 border-b border-slate-100 flex flex-wrap items-end gap-2">
            <div class="flex-1 min-w-[200px]">
                <x-form.input name="q" placeholder="Search ID, name, email, phone…" :value="request('q')" />
            </div>
            <div class="w-44">
                <x-form.select name="department_id" :options="$departments->pluck('name', 'id')" :selected="request('department_id')" placeholder="Department" />
            </div>
            <div class="w-44">
                <x-form.select name="status_id" :options="$statuses->pluck('name', 'id')" :selected="request('status_id')" placeholder="Status" />
            </div>
            <x-btn type="submit" icon="search">Search</x-btn>
            <x-btn href="{{ route('employees.index') }}" variant="secondary">Reset</x-btn>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Employee</th>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Department</th>
                        <th class="px-4 py-3 text-left">Position</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Hire Date</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($employees as $emp)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="h-9 w-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-semibold">
                                        {{ strtoupper(substr($emp->full_name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <a href="{{ route('employees.show', $emp) }}"
                                            class="font-medium text-slate-800 hover:text-indigo-600">
                                            {{ $emp->full_name }}
                                        </a>
                                        <div class="text-xs text-slate-500">
                                            {{ $emp->company_email ?: $emp->personal_email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $emp->employee_id }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $emp->department?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $emp->position?->name ?? ($emp->job_title ?? '—') }}</td>
                            <td class="px-4 py-3">
                                @if ($emp->employmentStatus)
                                    <x-badge :color="match ($emp->employmentStatus->code) {
                                        'active' => 'success',
                                        'probation' => 'warning',
                                        'resigned' => 'info',
                                        'terminated' => 'danger',
                                        default => 'slate',
                                    }">{{ $emp->employmentStatus->name }}</x-badge>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $emp->hire_date?->format('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex gap-1">
                                    <x-btn href="{{ route('employees.show', $emp) }}" variant="ghost"
                                        icon="eye">View</x-btn>
                                    @can_perm('employees.edit')
                                    <x-btn href="{{ route('employees.edit', $emp) }}" variant="ghost"
                                        icon="pencil">Edit</x-btn>
                                    @endcan_perm
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><x-empty title="No employees found"
                                    message="Try adjusting your search or add a new employee." /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$employees" />
    </x-card>
@endsection
