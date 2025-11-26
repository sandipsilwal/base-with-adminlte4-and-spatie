<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermissionRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view permissions', only: ['index']), //user must have 'view permissions' permission to access the index folder
            new Middleware('permission:create permissions', only: ['create','store']), // user must have 'create permissions' permission to access the create and store method
            new Middleware('permission:update permissions', only: ['edit','update']),
            new Middleware('permission:delete permissions', only: ['destroy']),
        ];
    }
    public function index(Request $request)
    {
        $q = $request->input('q');
        $perPage = (int) $request->input('per_page', 15);
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'desc');

        $query = Permission::query();

        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('guard_name', 'like', "%{$q}%");
            });
        }

        $allowedSorts = ['id', 'name', 'guard_name', 'created_at'];
        if (! in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        $permissions = $query->orderBy($sort, $direction)->paginate($perPage)->withQueryString();

        return view('permissions.index', compact('permissions', 'q', 'perPage', 'sort', 'direction'));
    }

    public function create()
    {
        return view('permissions.create');
    }

    public function store(PermissionRequest $request)
    {
        Permission::create($request->validated());

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }

    public function show(Permission $permission)
    {
        return view('permissions.show', compact('permission'));
    }

    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    public function update(PermissionRequest $request, Permission $permission)
    {
        $permission->update($request->validated());

        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }
}
