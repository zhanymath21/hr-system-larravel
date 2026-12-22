@extends('layouts.app')

@section('title', 'Import Employees')

@section('content')
    @php
        $breadcrumbs = [
            'Employees' => route('employees.index'),
            'Import' => null,
        ];
    @endphp

    <div class="mb-4">
        <h2 class="text-lg font-semibold text-slate-800">Import Employees</h2>
        <p class="text-xs text-slate-500">Upload an Excel file to bulk-create employees.</p>
    </div>

    @if (session('error'))
        <x-alert type="error" class="mb-4">{{ session('error') }}</x-alert>
    @endif
    @if (session('success'))
        <x-alert type="success" class="mb-4">{{ session('success') }}</x-alert>
    @endif

    @if (session('import_errors'))
        <x-card title="Validation Errors" class="mb-4">
            <div class="max-h-96 overflow-y-auto text-xs space-y-2">
                @foreach (session('import_errors') as $row)
                    <div class="border-l-4 border-rose-400 pl-3 py-1">
                        <div class="font-semibold text-rose-700">Row {{ $row['row'] }} —
                            {{ $row['data']['employee_id'] ?: '(no ID)' }}</div>
                        <ul class="list-disc list-inside text-rose-600">
                            @foreach ($row['errors'] as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </x-card>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Step 1: Download template --}}
        <x-card>
            <x-slot name="title">
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">1</span>
                    Download Template
                </div>
            </x-slot>

            <p class="text-sm text-slate-600 mb-3">
                Download the Excel template with the correct columns. Fill in one employee per row.
            </p>

            <ul class="text-xs text-slate-500 space-y-1 mb-4 list-disc list-inside">
                <li><strong>employee_id</strong>, <strong>first_name</strong>, <strong>last_name</strong> are required</li>
                <li>Lookup columns use <strong>code</strong> (e.g. <code>HR</code>, <code>full_time</code>,
                    <code>active</code>)</li>
                <li>Dates: <code>YYYY-MM-DD</code> or Excel date format</li>
                <li>Leave blank to skip a field</li>
            </ul>

            <x-btn href="{{ route('employees.import.template') }}" icon="download">
                Download Template (.xlsx)
            </x-btn>
        </x-card>

        {{-- Step 2: Upload --}}
        <x-card>
            <x-slot name="title">
                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">2</span>
                    Upload Filled File
                </div>
            </x-slot>

            <form method="POST" action="{{ route('employees.import.store') }}" enctype="multipart/form-data"
                class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Excel file (.xlsx, .xls, .csv) <span class="text-rose-500">*</span>
                    </label>
                    <input type="file" name="file" required accept=".xlsx,.xls,.csv"
                        class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100" />
                    <p class="mt-1 text-xs text-slate-400">Max 5 MB. All rows are validated first; if any fail, nothing is
                        imported.</p>
                    @error('file')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2">
                    <x-btn type="submit" icon="upload">Import Employees</x-btn>
                    <x-btn href="{{ route('employees.index') }}" variant="secondary">Cancel</x-btn>
                </div>
            </form>
        </x-card>
    </div>

    {{-- Lookup reference card --}}
    <x-card title="Lookup Codes Reference" class="mt-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div>
                <div class="font-semibold text-slate-700 mb-1">Department Codes</div>
                <ul class="text-slate-600 space-y-0.5">
                    @foreach (\App\Models\Department::orderBy('code')->get(['code', 'name']) as $d)
                        <li><code>{{ $d->code }}</code> — {{ $d->name }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <div class="font-semibold text-slate-700 mb-1">Position Codes</div>
                <ul class="text-slate-600 space-y-0.5">
                    @foreach (\App\Models\Position::orderBy('code')->get(['code', 'name']) as $p)
                        <li><code>{{ $p->code }}</code> — {{ $p->name }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <div class="font-semibold text-slate-700 mb-1">Others</div>
                <div class="text-slate-600 space-y-1">
                    <div><strong>Employment Type:</strong>
                        @foreach (\App\Models\EmploymentType::orderBy('code')->get() as $t)
                            <code>{{ $t->code }}</code>
                            @if (!$loop->last)
                                ,
                            @endif
                        @endforeach
                    </div>
                    <div><strong>Employment Status:</strong>
                        @foreach (\App\Models\EmploymentStatus::orderBy('code')->get() as $s)
                            <code>{{ $s->code }}</code>
                            @if (!$loop->last)
                                ,
                            @endif
                        @endforeach
                    </div>
                    <div><strong>Company:</strong>
                        @foreach (\App\Models\Company::orderBy('code')->get() as $c)
                            <code>{{ $c->code }}</code>
                            @if (!$loop->last)
                                ,
                            @endif
                        @endforeach
                    </div>
                    <div><strong>Office:</strong>
                        @foreach (\App\Models\Office::orderBy('code')->get() as $o)
                            <code>{{ $o->code }}</code>
                            @if (!$loop->last)
                                ,
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </x-card>
@endsection
