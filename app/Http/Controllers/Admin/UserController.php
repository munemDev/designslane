<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends ResourceController
{
    protected string $model = User::class;
    protected string $title = 'Admin users';
    protected string $singular = 'User';
    protected string $route = 'users';
    protected array $searchable = ['name', 'email'];
    protected string $orderBy = 'name';

    protected function fields(?Model $record): array
    {
        return [
            'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'max:120'], 'col' => 'col-md-6'],
            'email' => ['label' => 'Email', 'type' => 'email', 'rules' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($record?->id)], 'col' => 'col-md-6'],
            'password' => ['label' => $record ? 'New password' : 'Password', 'type' => 'password', 'virtual' => true, 'rules' => [$record ? 'nullable' : 'required', Password::min(12)->letters()->numbers()], 'col' => 'col-md-6', 'help' => $record ? 'Leave empty to keep the current password' : 'At least 12 characters with letters and numbers'],
            'is_admin' => ['label' => 'Admin access', 'type' => 'checkbox', 'virtual' => true, 'col' => 'col-md-6'],
        ];
    }

    protected function columns(): array
    {
        return ['name' => 'Name', 'email' => 'Email', 'is_admin' => 'Admin', 'created_at' => 'Created'];
    }

    protected function beforeSave(Model $record, Request $request): void
    {
        $attrs = [];
        if ($request->filled('password')) {
            $attrs['password'] = Hash::make($request->input('password'));
        }
        // Never let an admin lock themselves out.
        $attrs['is_admin'] = $record->is($request->user()) ? true : $request->boolean('is_admin');
        $record->forceFill($attrs);
    }

    public function destroy(string $record)
    {
        abort_if((string) auth()->id() === $record, 422, 'You cannot delete your own account.');

        return parent::destroy($record);
    }
}
