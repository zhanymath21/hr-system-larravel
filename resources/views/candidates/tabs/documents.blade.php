<div class="space-y-4">
    @can_perm('documents.upload')
    <x-card title="Upload Document">
        <form method="POST" action="{{ route('candidates.documents.store', $candidate) }}" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.select name="category" label="Category" required :options="[
                'cv_resume' => 'CV / Resume',
                'cover_letter' => 'Cover Letter',
                'national_id' => 'National ID',
                'passport' => 'Passport',
                'education_certificate' => 'Education Certificate',
                'training_certificate' => 'Training Certificate',
                'employment_certificate' => 'Employment Certificate',
                'recommendation_letter' => 'Recommendation Letter',
                'portfolio' => 'Portfolio',
                'other' => 'Other',
            ]" />
            <x-form.input name="title" label="Title" required />
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">File *</label>
                <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx,.zip"
                    class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700" />
            </div>
            <div class="md:col-span-3"><x-form.textarea name="description" label="Description" rows="2" /></div>
            <div class="md:col-span-3 text-right">
                <x-btn type="submit" icon="upload">Upload</x-btn>
            </div>
        </form>
    </x-card>
    @endcan_perm

    <x-card title="Documents">
        @forelse ($candidate->documents as $doc)
            <div class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0 gap-4">
                <div class="min-w-0">
                    <div class="font-medium text-slate-800 truncate">{{ $doc->title }}</div>
                    <div class="text-xs text-slate-500">
                        {{ str($doc->category)->replace('_', ' ')->title() }}
                        · {{ $doc->original_filename }}
                        · {{ number_format(($doc->file_size ?? 0) / 1024, 1) }} KB
                        · uploaded {{ $doc->created_at->format('d M Y') }}
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @can_perm('documents.download')
                    <a href="{{ route('candidates.documents.preview', [$candidate, $doc]) }}" target="_blank"
                        class="text-xs text-slate-600 hover:text-slate-800">Preview</a>
                    <a href="{{ route('candidates.documents.download', [$candidate, $doc]) }}"
                        class="text-xs text-indigo-600 hover:text-indigo-800">Download</a>
                    @endcan_perm
                    @can_perm('documents.delete')
                    <form method="POST" action="{{ route('candidates.documents.destroy', [$candidate, $doc]) }}"
                        onsubmit="return confirm('Delete this document?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-rose-600 hover:text-rose-800">Delete</button>
                    </form>
                    @endcan_perm
                </div>
            </div>
        @empty
            <x-empty title="No documents uploaded yet" />
        @endforelse
    </x-card>
</div>
