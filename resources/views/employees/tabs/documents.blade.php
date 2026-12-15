@php
    // Helper: human-readable file size
    $humanSize = function ($bytes) {
        $bytes = (int) $bytes;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    };

    // Helper: expiry status
    $expiryStatus = function ($doc) {
        if (!$doc->expiration_date) {
            return 'none';
        }
        if ($doc->expiration_date->isPast()) {
            return 'expired';
        }
        if ($doc->expiration_date->diffInDays(now()) <= 30) {
            return 'soon';
        }
        return 'ok';
    };

    // Read filter/search from query string
    $q = request('doc_q');
    $filterCat = request('doc_category');
    $filterExp = request('doc_expiry'); // all | valid | expiring | expired

    $documents = $employee->documents
        ->when(
            $q,
            fn($c) => $c->filter(
                fn($d) => stripos($d->title, $q) !== false ||
                    stripos($d->original_filename, $q) !== false ||
                    stripos($d->description, $q) !== false,
            ),
        )
        ->when($filterCat, fn($c) => $c->where('category', $filterCat))
        ->when($filterExp, function ($c) use ($filterExp) {
            return match ($filterExp) {
                'expired' => $c->filter(fn($d) => $d->expiration_date && $d->expiration_date->isPast()),
                'expiring' => $c->filter(
                    fn($d) => $d->expiration_date &&
                        !$d->expiration_date->isPast() &&
                        $d->expiration_date->diffInDays(now()) <= 30,
                ),
                'valid' => $c->filter(fn($d) => !$d->expiration_date || $d->expiration_date->isFuture()),
                default => $c,
            };
        })
        ->sortByDesc('created_at');

    $categories = [
        'employment_contract' => 'Employment Contract',
        'national_id' => 'National ID',
        'passport' => 'Passport',
        'cv' => 'CV / Résumé',
        'education_certificate' => 'Education Certificate',
        'training_certificate' => 'Training Certificate',
        'warning_letter' => 'Warning Letter',
        'promotion_letter' => 'Promotion Letter',
        'salary_adjustment_letter' => 'Salary Adjustment Letter',
        'resignation_letter' => 'Resignation Letter',
        'termination_letter' => 'Termination Letter',
        'other' => 'Other',
    ];
@endphp

<div class="space-y-4">
    @can_perm('documents.upload')
    <x-card title="Upload Document">
        <form method="POST" action="{{ route('employees.documents.store', $employee) }}" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.select name="category" label="Category" required :options="$categories" />
            <x-form.input name="title" label="Title" required />
            <x-form.input type="date" name="document_date" label="Document Date" />
            <x-form.input type="date" name="expiration_date" label="Expiration Date"
                hint="Leave blank if no expiry" />
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">File <span
                        class="text-rose-500">*</span></label>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.zip"
                    class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700" />
                <p class="mt-1 text-xs text-slate-400">Max 10 MB. Allowed: PDF, DOC, DOCX, JPG, PNG, XLS, XLSX, ZIP.</p>
            </div>
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_confidential" value="1" checked
                        class="rounded border-slate-300">
                    Confidential
                </label>
            </div>
            <div class="md:col-span-3"><x-form.textarea name="description" label="Description" rows="2" /></div>
            <div class="md:col-span-3 text-right"><x-btn type="submit" icon="upload">Upload</x-btn></div>
        </form>
    </x-card>
    @endcan_perm

    <x-card :padding="'p-0'">
        {{-- Header + Filters --}}
        <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center gap-2">
            <div class="flex-1 min-w-[180px]">
                <form method="GET" class="flex gap-2">
                    <input type="hidden" name="tab" value="documents">
                    <input type="text" name="doc_q" value="{{ $q }}"
                        placeholder="Search title / filename…"
                        class="block w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm" />
                    <select name="doc_category"
                        class="rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">All Categories</option>
                        @foreach ($categories as $val => $label)
                            <option value="{{ $val }}" @selected($filterCat === $val)>{{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <select name="doc_expiry"
                        class="rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">All Expiry</option>
                        <option value="valid" @selected($filterExp === 'valid')>Valid</option>
                        <option value="expiring" @selected($filterExp === 'expiring')>Expiring (≤30d)</option>
                        <option value="expired" @selected($filterExp === 'expired')>Expired</option>
                    </select>
                    <x-btn type="submit" variant="secondary" icon="search">Filter</x-btn>
                    @if ($q || $filterCat || $filterExp)
                        <x-btn href="{{ route('employees.show', ['employee' => $employee, 'tab' => 'documents']) }}"
                            variant="ghost">Reset</x-btn>
                    @endif
                </form>
            </div>
        </div>

        {{-- Document list --}}
        <div class="px-5">
            @forelse ($documents as $doc)
                @php $status = $expiryStatus($doc); @endphp
                <div
                    class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0 gap-4
                            {{ $status === 'expired' ? 'bg-rose-50/40 -mx-5 px-5' : '' }}">

                    <div class="min-w-0 flex items-start gap-3">
                        {{-- Category icon --}}
                        <div
                            class="h-9 w-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                            <x-icon name="file-text" class="h-4 w-4" />
                        </div>

                        <div class="min-w-0">
                            <div class="font-medium text-slate-800 truncate flex items-center gap-2">
                                {{ $doc->title }}
                                @if ($doc->is_confidential)
                                    <x-badge color="danger">Confidential</x-badge>
                                @endif
                                @if ($status === 'expired')
                                    <x-badge color="danger">Expired</x-badge>
                                @elseif ($status === 'soon')
                                    <x-badge color="warning">Expires in
                                        {{ $doc->expiration_date->diffInDays(now()) }}d</x-badge>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                <span class="font-medium">{{ str($doc->category)->replace('_', ' ')->title() }}</span>
                                · {{ $doc->original_filename }}
                                · {{ $humanSize($doc->file_size) }}
                                · uploaded {{ $doc->created_at->format('d M Y') }}
                                @if ($doc->expiration_date)
                                    · <span
                                        class="{{ $status === 'expired' ? 'text-rose-600 font-medium' : ($status === 'soon' ? 'text-amber-600 font-medium' : '') }}">
                                        expires {{ $doc->expiration_date->format('d M Y') }}
                                    </span>
                                @endif
                            </div>
                            @if ($doc->description)
                                <p class="text-xs text-slate-600 mt-1">{{ Str::limit($doc->description, 120) }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @can_perm('documents.download')
                        <a href="{{ route('employees.documents.preview', [$employee, $doc]) }}" target="_blank"
                            class="text-xs text-slate-600 hover:text-slate-800">Preview</a>
                        <a href="{{ route('employees.documents.download', [$employee, $doc]) }}"
                            class="text-xs text-indigo-600 hover:text-indigo-800">Download</a>
                        @endcan_perm
                        @can_perm('documents.delete')
                        <form method="POST" action="{{ route('employees.documents.destroy', [$employee, $doc]) }}"
                            onsubmit="return confirm('Delete this document?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                        @endcan_perm
                    </div>
                </div>
            @empty
                <div class="py-4">
                    <x-empty
                        title="{{ $q || $filterCat || $filterExp ? 'No matching documents' : 'No documents uploaded yet' }}"
                        message="{{ $q || $filterCat || $filterExp ? 'Try different filters.' : 'Upload the first document using the form above.' }}" />
                </div>
            @endforelse
        </div>

        {{-- Footer count --}}
        @if ($documents->count() > 0)
            <div class="px-5 py-3 border-t border-slate-100 text-xs text-slate-500">
                Showing {{ $documents->count() }} of {{ $employee->documents->count() }} documents
                @if ($q || $filterCat || $filterExp)
                    (filtered)
                @endif
            </div>
        @endif
    </x-card>
</div>
