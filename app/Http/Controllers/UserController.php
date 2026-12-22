<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\DocumentStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role')
            ->when($request->q, function ($q, $term) {
                $q->where(function ($w) use ($term) {
                    $w->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->when($request->role_id, fn($q, $v) => $q->where('role_id', $v))
            ->when($request->status === 'active',   fn($q) => $q->where('is_active', true))
            ->when($request->status === 'inactive', fn($q) => $q->where('is_active', false))
            ->orderBy('name');

        return view('users.index', [
            'users'  => $query->paginate(15)->withQueryString(),
            'roles'  => Role::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create()
    {
        return view('users.create', [
            'roles' => Role::orderBy('name')->get(['id', 'name', 'description']),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = DocumentStorage::store($request->file('avatar'), 'users/avatars');
        }

        $user = User::create($data);

        ActivityLogger::log(
            'user.created',
            'users',
            $user->id,
            "Created user {$user->email} with role {$user->role?->name}"
        );

        return redirect()->route('users.show', $user)
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load('role.permissions');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', [
            'user'  => $user,
            'roles' => Role::orderBy('name')->get(['id', 'name', 'description']),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        // Password: only update if provided
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('avatar')) {
            DocumentStorage::delete($user->avatar);
            $data['avatar'] = DocumentStorage::store($request->file('avatar'), 'users/avatars');
        }

        $user->update($data);

        ActivityLogger::log(
            'user.updated',
            'users',
            $user->id,
            "Updated user {$user->email}"
        );

        return redirect()->route('users.show', $user)
            ->with('success', 'User updated successfully.');
    }

    public function destroy(Request $request, User $user)
    {
        // Prevent self-deletion
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting last super admin
        if (
            $user->role?->slug === 'super_admin' &&
            User::whereHas('role', fn($q) => $q->where('slug', 'super_admin'))->count() <= 1
        ) {
            return back()->with('error', 'Cannot delete the last Super Admin.');
        }

        ActivityLogger::log(
            'user.deleted',
            'users',
            $user->id,
            "Deleted user {$user->email}"
        );

        DocumentStorage::delete($user->avatar);
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Toggle active/inactive without full edit.
     */
    public function toggleActive(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot disable your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        ActivityLogger::log(
            'user.toggled',
            'users',
            $user->id,
            "User {$user->email} " . ($user->is_active ? 'enabled' : 'disabled')
        );

        return back()->with(
            'success',
            "User {$user->email} " . ($user->is_active ? 'enabled' : 'disabled') . '.'
        );
    }

    public function avatar(User $user)
    {
        abort_unless($user->avatar && Storage::disk('private')->exists($user->avatar), 404);
        return Storage::disk('private')->response($user->avatar);
    }
}
