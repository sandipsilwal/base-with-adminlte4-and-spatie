<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view roles', only: ['index']), //user must have 'view roles' permission to access the index folder
            new Middleware('permission:create roles', only: ['create', 'store']), // user must have 'create roles' permission to access the create and store method
            new Middleware('permission:update roles', only: ['edit', 'update']), // user must have 'update roles' permission to access the edit and update method
            new Middleware('permission:delete roles', only: ['destroy']), // user must have 'delete roles' permission to access the destroy method
        ];
    }
    public function index(Request $request)
    {
        // $auth = auth()->user();
        $authLevel = auth()->user()->role_level ?? 9999;
        $q = $request->input('q');
        $perPage = (int) $request->input('per_page', 15);
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'desc');

        // $query = Role::query();
        // $query = $query->where('level', '>=', $auth->role_level);
        // $query = Role::where('level', '>=', $auth->role_level);
        $query = Role::where('level', '>=', (int) $authLevel);
        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('guard_name', 'like', "%{$q}%")
                    ->orWhere('level', 'like', "%{$q}%");
            });
        }

        // allow sorting only on safe columns
        $allowedSorts = ['id', 'name', 'guard_name', 'level', 'created_at'];
        if (! in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        $roles = $query->orderBy($sort, $direction)->paginate($perPage)->withQueryString();

        return view('roles.index', compact('roles', 'q', 'perPage', 'sort', 'direction'));
    }

    public function create()
    {
        $permissions = Permission::all()->groupBy(function ($perm) {
            $parts = explode(' ', $perm->name);
            return count($parts) > 1 ? end($parts) : 'Other';
        });
        return view('roles.create', compact('permissions'));
    }

    public function store(RoleRequest $request)
    {
        $data = $request->validated();

        $role = Role::create([
            'name' => $data['name'],
            'level' => $data['level'],
            'guard_name' => 'web'
        ]);

        if ($request->has('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }



    public function show(Role $role)
    {
        return view('roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $auth = auth()->user();

        if ($role->level < $auth->role_level) {
            return back()->with('error', 'You cannot edit a higher-level role.');
        }

        $permissions = Permission::all()->groupBy(function ($perm) {
            $parts = explode(' ', $perm->name);
            return count($parts) > 1 ? end($parts) : 'Other';
        });

        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }


    public function update(RoleRequest $request, Role $role)
    {
        $role->update([
            'name' => $request->name,
            'level' => $request->level,
        ]);

        $permissions = Permission::whereIn('id', $request->permissions ?? [])->get();

        $role->syncPermissions($permissions);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }



    public function destroy(Role $role)
    {
        $auth = auth()->user();

        if ($role->level < $auth->role_level) {
            return back()->with('error', 'You cannot delete a higher-level role.');
        }
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
