@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
    @php
        $breadcrumbs = ['Employees' => route('employees.index'), 'Add Employee' => null];
        $sectionCount = 7; // Basic, Contact, Address, Education, Employment, Sensitive, Photo
    @endphp

    {{-- Header --}}
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Add New Employee</h2>
            <p class="text-xs text-slate-500">
                Fill in the details below. Fields marked <span class="text-rose-500">*</span> are required.
                Employee ID must be entered manually.
            </p>
        </div>
        <x-btn href="{{ route('employees.index') }}" variant="secondary">Cancel</x-btn>
    </div>

    {{-- Global error alert --}}
    @if ($errors->any())
        <x-alert type="error" class="mb-4">
            <strong>Please fix the following errors:</strong>
            <ul class="mt-1 list-disc list-inside text-xs">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" class="space-y-6"
        x-data="{ dirty: false, saving: false }" @input="dirty = true" @submit="saving = true; dirty = false" x-init="$watch('dirty', v => v && window.addEventListener('beforeunload', (e) => { e.preventDefault();
            e.returnValue = ''; }))">
        @csrf
        <input type="hidden" name="action" value="save" x-ref="actionInput">

        @include('employees._form')

        {{-- Sticky action bar --}}
        <div
            class="sticky bottom-0 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 py-3 bg-white/95 backdrop-blur border-t border-slate-200 flex items-center justify-between gap-2 z-20">
            <div class="text-xs text-slate-500" x-show="dirty" x-cloak>
                <span class="inline-flex h-2 w-2 rounded-full bg-amber-500 mr-1"></span>
                Unsaved changes
            </div>
            <div class="text-xs text-slate-400" x-show="!dirty">
                Ready to save
            </div>
            <div class="flex items-center gap-2">
                <x-btn href="{{ route('employees.index') }}" variant="secondary" type="button">Cancel</x-btn>
                <x-btn type="button" variant="secondary" icon="plus"
                    @click="$refs.actionInput.value='save_and_new'; $el.closest('form').requestSubmit()">
                    Save & Add Another
                </x-btn>
                <x-btn type="submit" icon="check" x-bind:disabled="saving">
                    <span x-show="!saving">Create Employee</span>
                    <span x-show="saving" x-cloak>Saving…</span>
                </x-btn>
            </div>
        </div>
    </form>

    {{-- Auto-scroll to first error --}}
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const firstError = document.querySelector('.text-rose-600');
                if (firstError) firstError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });
        </script>
    @endif
@endsection
