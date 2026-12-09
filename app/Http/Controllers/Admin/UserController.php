<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->orderBy('name')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        User::query()->create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $losesAdminPrivilege = $user->isAdmin()
            && ($data['role'] !== User::ROLE_ADMIN || ! (bool) $data['is_active']);

        if ($losesAdminPrivilege && $this->isLastActiveAdmin($user)) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Minimal harus ada satu akun Admin yang aktif.']);
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin() && $this->isLastActiveAdmin($user)) {
            return back()->withErrors([
                'user' => 'Admin terakhir tidak dapat dihapus.',
            ]);
        }

        if (Auth::id() === $user->id) {
    return back()->withErrors([
        'user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.',
    ]);
}

        try {
            $user->delete();
        } catch (QueryException) {
            return back()->withErrors([
                'user' => 'Pengguna tidak dapat dihapus karena masih memiliki riwayat transaksi atau stok.',
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    private function isLastActiveAdmin(User $user): bool
    {
        $otherActiveAdmins = User::query()
            ->where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->where('id', '!=', $user->id)
            ->count();

        return $otherActiveAdmins === 0;
    }
}