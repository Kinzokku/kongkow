<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Halaman ini hanya mengelola pemain dan host. Akun admin dibuat lewat seeder.
        $query = User::whereIn('role', ['player', 'host']);

        if ($request->search) {
            // dibungkus kurung: (name LIKE ... OR email LIKE ...) AND role = ...
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validateUser($request);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', __('User added.'));
    }

    public function edit(User $user)
    {
        abort_if($user->isAdmin(), 403);

        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->isAdmin(), 403);
        $data = $this->validateUser($request, $user);

        // Password hanya diganti kalau diisi
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', __('User updated.'));
    }

    public function destroy(User $user)
    {
        abort_if($user->isAdmin(), 403);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', __('User deleted.'));
    }

    // Aturan validasi dipakai bersama oleh store() dan update()
    private function validateUser(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:100', Rule::unique('users')->ignore($user)],
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:player,host',
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
        ]);
        $data['is_active'] = $request->boolean('is_active'); // checkbox tidak dicentang = false

        return $data;
    }
}
