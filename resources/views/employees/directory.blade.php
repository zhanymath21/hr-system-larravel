@extends('layouts.app')

@section('title', 'Employee Directory')

@section('content')
    @php $breadcrumbs = ['Employees' => route('employees.index'), 'Directory' => null]; @endphp

    <div class="mb-4">
        <form method="GET" class="flex gap-2">
            <div class="flex-1"><x-form.input name="q" placeholder="Search directory…" :value="request('q')" /></div>
            <x-btn type="submit" icon="search">Search</x-btn>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse ($employees as $emp)
            <a href="{{ route('employees.show', $emp) }}"
                class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 hover:border-indigo-300 hover:shadow transition">
                <div class="flex items-center gap-3">
                    <span
                        class="h-12 w-12 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-semibold">
                        {{ strtoupper(substr($emp->full_name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <div class="font-medium text-slate-800 truncate">{{ $emp->full_name }}</div>
                        <div class="text-xs text-slate-500 truncate">{{ $emp->position?->name ?? ($emp->job_title ?? '—') }}
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-xs text-slate-500 space-y-0.5">
                    <div>{{ $emp->department?->name ?? '—' }}</div>
                    <div>{{ $emp->company_email ?: $emp->personal_email ?: $emp->primary_phone ?: '—' }}</div>
                </div>
            </a>
        @empty
            <div class="col-span-full"><x-empty title="No employees found" /></div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>
@endsection
