<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Daftar pengguna dengan pencarian dan filter role.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $role = $request->enum('role', Role::class);

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role, fn ($query) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'roles' => Role::cases(),
            'filters' => [
                'search' => $search,
                'role' => $role?->value,
            ],
        ]);
    }

    /**
     * Form tambah pengguna.
     */
    public function create(): View
    {
        return view('users.create', [
            'user' => new User(['is_active' => true]),
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'phone', 'password']));
        $user->role = $request->enum('role', Role::class);
        $user->is_active = $request->boolean('is_active');
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Form ubah pengguna.
     */
    public function edit(User $user): View
    {
        return view('users.edit', [
            'user' => $user,
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Menyimpan perubahan pengguna. Password hanya diganti bila diisi.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $isSelf = $request->user()->is($user);
        if ($isSelf && ($request->enum('role', Role::class) !== Role::Admin || ! $request->boolean('is_active'))) {
            return back()->withInput()
                ->with('error', 'Anda tidak dapat mengubah role atau menonaktifkan akun Anda sendiri.');
        }
        $user->fill($request->safe()->only(['name', 'email', 'phone']));
        $user->role = $request->enum('role', Role::class);
        $user->is_active = $request->boolean('is_active');
        if ($request->filled('password')) {
            $user->password = $request->validated('password');
        }
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }
}
