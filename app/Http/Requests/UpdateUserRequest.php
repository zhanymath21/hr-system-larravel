<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('users.manage');
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            // Password optional on update
            'password'  => ['nullable', 'confirmed', Password::min(8)],
            'role_id'   => ['required', 'exists:roles,id'],
            'phone'     => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
            'avatar'    => ['nullable', 'image', 'max:2048'],
        ];
    }
}
