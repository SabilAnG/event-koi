<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $role = $request->input('role');

        $users = User::query()
            ->with('roles')
            ->when($q !== '', fn ($qb) => $qb->where(fn ($w) =>
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
            ))
            ->when($role, fn ($qb) => $qb->whereHas('roles', fn ($w) => $w->where('name', $role)))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $roles = RoleName::all();
        $statuses = collect(UserStatus::cases());

        return view('admin.users.index', compact('users', 'roles', 'statuses', 'q', 'role'));
    }

    public function edit(User $user): View
    {
        $roles = RoleName::all();
        $statuses = collect(UserStatus::cases());
        return view('admin.users.edit', compact('user', 'roles', 'statuses'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name'   => 'required|string|max:120',
            'email'  => 'required|email|max:160|unique:users,email,'.$user->id,
            'phone'  => 'nullable|string|max:30',
            'status' => 'required|in:'.implode(',', array_map(fn ($c) => $c->value, UserStatus::cases())),
            'role'   => 'required|in:'.implode(',', RoleName::all()),
        ]);

        $user->update([
            'name'   => $data['name'],
            'email'  => $data['email'],
            'phone'  => $data['phone'] ?? null,
            'status' => UserStatus::from($data['status']),
        ]);
        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna diperbarui.');
    }
}
