@php
    $editing = isset($user);
    $val = fn($field, $default = null) => old($field, $editing ? $user->{$field} : $default);
@endphp

<div class="space-y-4">

    <x-card title="Account Information">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form.input name="name" label="Full Name" :value="$val('name')" required />
            <x-form.input type="email" name="email" label="Email" :value="$val('email')" required />

            <x-form.input name="phone" label="Phone Number" :value="$val('phone')" />
            <x-form.select name="role_id" label="Role" required :selected="$val('role_id')" :options="isset($roles) ? $roles->pluck('name', 'id') : []" />
        </div>
    </x-card>

    <x-card title="Security">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form.input type="password" name="password" label="Password" :required="!$editing" :hint="$editing ? 'Leave blank to keep current password' : 'Minimum 8 characters'" />
            <x-form.input type="password" name="password_confirmation" label="Confirm Password" :required="!$editing" />
        </div>

        <div class="mt-4">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editing ? $user->is_active : true))
                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                <span>Account is active (user can log in)</span>
            </label>
        </div>
    </x-card>

    <x-card title="Avatar">
        <div class="flex items-start gap-4" x-data="{ preview: {{ $editing && $user->avatar ? "'" . route('users.avatar', $user) . "'" : 'null' }} }">
            <div
                class="h-20 w-20 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-2xl overflow-hidden shrink-0">
                <template x-if="preview">
                    <img :src="preview" class="h-full w-full object-cover" alt="">
                </template>
                <template x-if="!preview">
                    <span>{{ strtoupper(substr($val('name', 'U'), 0, 1)) }}</span>
                </template>
            </div>
            <div class="flex-1">
                <input type="file" name="avatar" accept="image/*"
                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                    class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100" />
                <p class="mt-1 text-xs text-slate-400">JPG, PNG. Max 2 MB.</p>
                @error('avatar')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </x-card>
</div>
