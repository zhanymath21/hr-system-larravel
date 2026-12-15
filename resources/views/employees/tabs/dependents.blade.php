<div class="space-y-4">
    @can_perm('employees.edit')
    <x-card title="Add Dependent">
        <form method="POST" action="{{ route('employees.dependents.store', $employee) }}" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.input name="dependent_name" label="Dependent Name" required />
            <x-form.select name="relationship" label="Relationship" required :options="[
                'spouse' => 'Spouse',
                'son' => 'Son',
                'daughter' => 'Daughter',
                'father' => 'Father',
                'mother' => 'Mother',
                'other' => 'Other',
            ]" />
            <x-form.select name="gender" label="Gender" :options="['male' => 'Male', 'female' => 'Female', 'other' => 'Other']" />
            <x-form.input type="date" name="date_of_birth" label="Date of Birth" />
            <x-form.input name="national_id" label="National ID / Passport" />
            <x-form.input name="occupation" label="Occupation" />
            <x-form.input name="phone_number" label="Phone Number" />

            {{-- ▼ Checkbox baru sesuai Form Lamaran ▼ --}}
            <div class="flex items-end gap-4">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_financially_dependent" value="1" checked
                        class="rounded border-slate-300"> Financially dependent
                </label>
            </div>
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="has_own_income" value="1" class="rounded border-slate-300"> Has
                    own income
                </label>
            </div>
            {{-- ▲ Checkbox baru ▲ --}}

            <div class="md:col-span-3"><x-form.textarea name="address" label="Address" rows="2" /></div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Supporting Document</label>
                <input type="file" name="supporting_document"
                    class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700" />
            </div>
            <div class="md:col-span-3"><x-form.textarea name="remarks" label="Remarks" rows="2" /></div>
            <div class="md:col-span-3 text-right"><x-btn type="submit" icon="plus">Add Dependent</x-btn></div>
        </form>
    </x-card>
    @endcan_perm

    <x-card title="Dependents">
        @forelse ($employee->dependents as $d)
            <div class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0">
                <div>
                    <div class="font-medium text-slate-800">
                        {{ $d->dependent_name }}
                        @if ($d->is_financially_dependent)
                            <x-badge color="info" class="ml-1">Dependent</x-badge>
                        @endif
                        {{-- ▼ Badge baru ▼ --}}
                        @if ($d->has_own_income)
                            <x-badge color="success" class="ml-1">Has income</x-badge>
                        @endif
                        {{-- ▲ Badge baru ▲ --}}
                    </div>
                    <div class="text-xs text-slate-500">
                        {{ ucfirst($d->relationship) }}
                        @if ($d->date_of_birth)
                            · {{ $d->date_of_birth->format('d M Y') }}
                        @endif
                        @if ($d->occupation)
                            · {{ $d->occupation }}
                        @endif
                    </div>
                </div>
                @can_perm('employees.edit')
                <form method="POST" action="{{ route('employees.dependents.destroy', [$employee, $d]) }}"
                    onsubmit="return confirm('Remove this dependent?')">
                    @csrf @method('DELETE')
                    <button class="text-rose-600 hover:text-rose-800 text-xs">Remove</button>
                </form>
                @endcan_perm
            </div>
        @empty
            <x-empty title="No dependents recorded yet" />
        @endforelse
    </x-card>
</div>
