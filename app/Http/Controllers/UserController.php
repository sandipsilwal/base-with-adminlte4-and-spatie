<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view users', only: ['index']), //user must have 'view users' permission to access the index folder
            new Middleware('permission:create users', only: ['create','store']), // user must have 'create users' permission to access the create and store method
            new Middleware('permission:update users', only: ['edit','update']), // user must have 'update users' permission to access the edit and update method
            new Middleware('permission:delete users', only: ['destroy']), // user must have 'delete users' permission to access the destroy method
        ];
    }
    /**
     * Display a listing of users with search/sort/pagination
     * and restrict visible users by role level.
     */
    public function index(Request $request)
    {
        $q = $request->input('q');
        $perPage = (int) $request->input('per_page', 15);
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'desc');

        // allowed sort columns
        $allowedSorts = ['id', 'name', 'email', 'created_at'];
        if (! in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        // Determine current user's min role level (treat no-roles as very high numeric so they see lower-level roles)
        $authRoles = auth()->user()->roles ?? collect();
        // If auth user has no roles, set currentLevel to very large number so they don't see privileged users
        $currentLevel = $authRoles->isNotEmpty() ? $authRoles->min('level') : PHP_INT_MAX;

        // Query users: exclude users that have any role with level < $currentLevel (i.e. higher privilege)
        $query = User::with('roles')
            ->whereDoesntHave('roles', function ($qRole) use ($currentLevel) {
                $qRole->where('level', '<', $currentLevel);
            });

        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->orderBy($sort, $direction)
                       ->paginate($perPage)
                       ->withQueryString();

        return view('users.index', compact('users', 'q', 'perPage', 'sort', 'direction'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $authRoles = auth()->user()->roles ?? collect();
        $currentLevel = $authRoles->isNotEmpty() ? $authRoles->min('level') : PHP_INT_MAX;

        // roles that current user is allowed to assign (level >= currentLevel)
        // eager load permissions to display on the form
        $roles = Role::with('permissions')->where('level', '>=', $currentLevel)->orderBy('level')->get();

        return view('users.create', compact('roles'));
    }

    /**
     * Store new user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles' => 'required|array',
            'roles.*' => 'integer|exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // convert role IDs to Role models and sync
        $selectedRoles = Role::whereIn('id', $request->roles)->get();
        $user->syncRoles($selectedRoles);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show single user.
     */
    public function show(User $user)
    {
        $user->load('roles');
        return view('users.show', compact('user'));
    }

    /**
     * Show edit form.
     */
    public function edit(User $user)
    {
        $authRoles = auth()->user()->roles ?? collect();
        $currentLevel = $authRoles->isNotEmpty() ? $authRoles->min('level') : PHP_INT_MAX;

        // eager load permissions to display on the form
        $roles = Role::with('permissions')->where('level', '>=', $currentLevel)->orderBy('level')->get();
        $userRoleIds = $user->roles->pluck('id')->toArray();

        return view('users.edit', compact('user', 'roles', 'userRoleIds'));
    }

    /**
     * Update user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'roles' => 'required|array',
            'roles.*' => 'integer|exists:roles,id',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        $selectedRoles = Role::whereIn('id', $request->roles)->get();
        $user->syncRoles($selectedRoles);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Delete user.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
