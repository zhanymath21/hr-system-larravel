@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    @php
        $breadcrumbs = [
            'Users' => route('users.index'),
            $user->name => route('users.show', $user),
            'Edit' => null,
        ];
    @endphp

    <div class="mb-4">
        <h2 class="text-lg font-semibold text-slate-800">Edit User</h2>
        <p class="text-xs text-slate-500">Editing <strong>{{ $user->email }}</strong></p>
    </div>

    @if ($errors->any())
        <x-alert type="error" class="mb-4">
            <strong>Please fix:</strong>
            <ul class="mt-1 list-disc list-inside text-xs">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')
        @include('users._form')

        <div class="flex items-center justify-end gap-2">
            <x-btn href="{{ route('users.show', $user) }}" variant="secondary">Cancel</x-btn>
            <x-btn type="submit" icon="check">Save Changes</x-btn>
        </div>
    </form>
@endsection
