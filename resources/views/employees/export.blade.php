@extends('layouts.app')

@section('title', 'Export Employees')

@section('content')
    @php
        $breadcrumbs = [
            'Employees' => route('employees.index'),
            'Export' => null,
        ];
    @endphp

    <div class="mb-4">
        <h2 class="text-lg font-semibold text-slate-800">Export Employees</h2>
        <p class="text-xs text-slate-500">Filter the data, choose a format, and download.</p>
    </div>

    <form method="POST" action="{{ route('employees.export.run') }}">
        @csrf

        {{-- Filters --}}
        <x-card title="Filters" class="mb-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-form.select name="status_id" label="Employment Status" :options="$statuses->pluck('name', 'id')" :selected="old('status_id')"
                    placeholder="All statuses" />

                <x-form.select name="department_id" label="Department" :options="$departments->pluck('name', 'id')" :selected="old('department_id')"
                    placeholder="All departments" />

                <x-form.select name="office_id" label="Office Location" :options="$offices->pluck('name', 'id')" :selected="old('office_id')"
                    placeholder="All offices" />

                <x-form.select name="position_id" label="Position" :options="$positions->pluck('name', 'id')" :selected="old('position_id')"
                    placeholder="All positions" />

                <x-form.input type="date" name="date_from" label="Hire Date From" :value="old('date_from')" />
                <x-form.input type="date" name="date_to" label="Hire Date To" :value="old('date_to')" />
            </div>
        </x-card>

        {{-- Format --}}
        <x-card title="Export Format">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <label
                    class="flex items-start gap-3 border rounded-lg p-4 cursor-pointer hover:border-indigo-400 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                    <input type="radio" name="format" value="xlsx" checked class="mt-1">
                    <div>
                        <div class="font-medium text-slate-800">Excel (.xlsx)</div>
                        <div class="text-xs text-slate-500">Best for spreadsheets & filters</div>
                    </div>
                </label>
                <label
                    class="flex items-start gap-3 border rounded-lg p-4 cursor-pointer hover:border-indigo-400 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                    <input type="radio" name="format" value="csv" class="mt-1">
                    <div>
                        <div class="font-medium text-slate-800">CSV</div>
                        <div class="text-xs text-slate-500">Universal, for import into other systems</div>
                    </div>
                </label>
                <label
                    class="flex items-start gap-3 border rounded-lg p-4 cursor-pointer hover:border-indigo-400 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                    <input type="radio" name="format" value="pdf" class="mt-1">
                    <div>
                        <div class="font-medium text-slate-800">PDF</div>
                        <div class="text-xs text-slate-500">Ready to print or email</div>
                    </div>
                </label>
            </div>

            @error('format')
                <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
            @enderror

            <div class="mt-4 flex items-center gap-2">
                <x-btn type="submit" icon="download">Download Export</x-btn>
                <x-btn href="{{ route('employees.index') }}" variant="secondary">Cancel</x-btn>
            </div>
        </x-card>
    </form>
@endsection
