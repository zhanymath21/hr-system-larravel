@extends('layouts.app')

@section('title', $user->name)

@section('content')
    @php
        $breadcrumbs = [
            'Users' => route('users.index'),
            $user->name => null,
        ];
    @endphp

    <div
        class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-4">
        <div
            class="h-16 w-16 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-2xl overflow-hidden">
            @if ($user->avatar)
                <img src="{{ route('users.avatar', $user) }}" class="h-full w-full object-cover" alt="">
            @else
                {{ strtoupper(substr($user->name, 0, 1)) }}
            @endif
        </div>
        <div class="flex-1">
            <h2 class="text-lg font-semibold text-slate-800">{{ $user->name }}</h2>
            <div class="text-xs text-slate-500">{{ $user->email }} · {{ $user->phone ?: '—' }}</div>
            <div class="mt-1 flex items-center gap-2">
                @if ($user->role)
                    <x-badge color="indigo">{{ $user->role->name }}</x-badge>
                @endif
                @if ($user->is_active)
                    <x-badge color="success">Active</x-badge>
                @else
                    <x-badge color="slate">Inactive</x-badge>
                @endif
            </div>
        </div>
        <div class="flex gap-2 flex-wrap">
            <x-btn href="{{ route('users.edit', $user) }}" variant="secondary" icon="pencil">Edit</x-btn>

            @if ($user->id !== auth()->id())
                <form method="POST" action="{{ route('users.toggle-active', $user) }}">
                    @csrf @method('PATCH')
                    <x-btn type="submit" variant="{{ $user->is_active ? 'ghost' : 'success' }}">
                        {{ $user->is_active ? 'Disable' : 'Enable' }}
                    </x-btn>
                </form>
                <form method="POST" action="{{ route('users.destroy', $user) }}"
                    onsubmit="return confirm('Delete this user permanently?')">
                    @csrf @method('DELETE')
                    <x-btn type="submit" variant="danger" icon="trash">Delete</x-btn>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-card title="Account Info">
            <dl class="text-sm space-y-2">
                <div class="flex justify-between border-b border-slate-100 py-1">
                    <dt class="text-slate-500">Role</dt>
                    <dd class="font-medium text-slate-800">{{ $user->role?->name ?? '—' }}</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 py-1">
                    <dt class="text-slate-500">Role Description</dt>
                    <dd class="text-slate-700 text-right">{{ $user->role?->description ?? '—' }}</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 py-1">
                    <dt class="text-slate-500">Phone</dt>
                    <dd class="text-slate-800">{{ $user->phone ?: '—' }}</dd>
                </div>
                <div class="flex justify-between border-b border-slate-100 py-1">
                    <dt class="text-slate-500">Last Login</dt>
                    <dd class="text-slate-800">{{ $user->last_login_at?->format('d M Y H:i') ?? 'Never' }}</dd>
                </div>
                <div class="flex justify-between py-1">
                    <dt class="text-slate-500">Last IP</dt>
                    <dd class="text-slate-800 font-mono text-xs">{{ $user->last_login_ip ?: '—' }}</dd>
                </div>
            </dl>
        </x-card>

        <x-card title="Permissions ({{ $user->role?->permissions->count() ?? 0 }})">
            @if ($user->role && $user->role->permissions->count() > 0)
                @php
                    $grouped = $user->role->permissions->groupBy('group');
                @endphp
                <div class="space-y-3 text-sm">
                    @foreach ($grouped as $group => $perms)
                        <div>
                            <div class="text-xs font-semibold text-slate-500 uppercase">{{ $group }}</div>
                            <div class="mt-1 flex flex-wrap gap-1">
                                @foreach ($perms as $p)
                                    <x-badge color="slate">{{ $p->name }}</x-badge>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty title="No permissions assigned" message="This role has no permissions." />
            @endif
        </x-card>
    </div>
@endsection
