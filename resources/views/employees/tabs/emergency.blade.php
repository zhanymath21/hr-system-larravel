@php
    $relationships = [
        'Spouse' => 'Spouse',
        'Parent' => 'Parent',
        'Father' => 'Father',
        'Mother' => 'Mother',
        'Sibling' => 'Sibling',
        'Child' => 'Child',
        'Relative' => 'Relative',
        'Friend' => 'Friend',
        'Colleague' => 'Colleague',
        'Other' => 'Other',
    ];
@endphp

<div class="space-y-4">
    @can_perm('employees.edit')
    <x-card title="Add Emergency Contact">
        <form method="POST" action="{{ route('employees.emergency-contacts.store', $employee) }}"
            class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.input name="contact_name" label="Contact Name" required />
            <x-form.select name="relationship" label="Relationship" required :options="$relationships" />
            <x-form.input name="phone_number" label="Phone Number" required />
            <x-form.input name="secondary_phone" label="Secondary Phone" />
            <x-form.input type="email" name="email" label="Email" />
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_primary" value="1" class="rounded border-slate-300">
                    Primary contact
                </label>
            </div>
            <div class="md:col-span-3"><x-form.textarea name="address" label="Address" rows="2" /></div>
            <div class="md:col-span-3"><x-form.textarea name="remarks" label="Remarks" rows="2" /></div>
            <div class="md:col-span-3 text-right"><x-btn type="submit" icon="plus">Add Contact</x-btn></div>
        </form>
    </x-card>
    @endcan_perm

    <x-card title="Emergency Contacts ({{ $employee->emergencyContacts->count() }})">
        @php
            // Primary contact(s) first, then by created_at desc
            $sortedContacts = $employee->emergencyContacts->sortBy([
                fn($a, $b) => $b->is_primary <=> $a->is_primary,
                fn($a, $b) => $b->created_at <=> $a->created_at,
            ]);
        @endphp

        @forelse ($sortedContacts as $c)
            <div
                class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0 gap-4
                        {{ $c->is_primary ? 'bg-emerald-50/30 -mx-5 px-5' : '' }}">

                <div class="min-w-0 flex items-start gap-3">
                    {{-- Icon --}}
                    <div class="h-9 w-9 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <x-icon name="phone" class="h-4 w-4" />
                    </div>

                    <div class="min-w-0">
                        <div class="font-medium text-slate-800 flex items-center gap-2 flex-wrap">
                            {{ $c->contact_name }}
                            @if ($c->is_primary)
                                <x-badge color="success">★ Primary</x-badge>
                            @endif
                        </div>

                        <div class="text-xs text-slate-500 mt-0.5">
                            <span class="font-medium">{{ $c->relationship }}</span>
                            · <span class="font-mono">{{ $c->phone_number }}</span>
                            @if ($c->secondary_phone)
                                · <span class="font-mono">{{ $c->secondary_phone }}</span>
                            @endif
                        </div>

                        @if ($c->email)
                            <div class="text-xs text-slate-500 mt-0.5">
                                <a href="mailto:{{ $c->email }}" class="text-indigo-600 hover:text-indigo-800">
                                    {{ $c->email }}
                                </a>
                            </div>
                        @endif

                        @if ($c->address)
                            <div class="text-xs text-slate-500 mt-0.5 flex items-start gap-1">
                                <x-icon name="map-pin" class="h-3 w-3 mt-0.5 shrink-0" />
                                <span>{{ $c->address }}</span>
                            </div>
                        @endif

                        @if ($c->remarks)
                            <p class="text-xs text-slate-600 mt-1 italic">{{ $c->remarks }}</p>
                        @endif
                    </div>
                </div>

                @can_perm('employees.edit')
                <form method="POST" action="{{ route('employees.emergency-contacts.destroy', [$employee, $c]) }}"
                    onsubmit="return confirm('Remove this contact?')">
                    @csrf @method('DELETE')
                    <button class="text-rose-600 hover:text-rose-800 text-xs">Remove</button>
                </form>
                @endcan_perm
            </div>
        @empty
            <x-empty title="No emergency contacts yet"
                message="Please add at least one emergency contact for safety purposes." />
        @endforelse
    </x-card>
</div>
