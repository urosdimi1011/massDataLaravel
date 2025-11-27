<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermissionRequest;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{


    public function __construct()
    {

    }

    public function index()
    {
        $permissions = Permission::withCount('users')->latest()->get();

        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        return view('user-management.permissions.create');
    }

    public function store(PermissionRequest $request)
    {
        Permission::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('user-management.permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    public function show(Permission $permission)
    {
        $permission->load('users');

        return view('permissions.show', compact('permission'));
    }

    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));

    }

    public function update(PermissionRequest $request, Permission $permission)
    {
        $permission->update([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('user-management.permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission)
    {
        if ($permission->users()->exists()) {
            return redirect()
                ->route('user-management.permissions.index')
                ->with('error', 'Cannot delete permission. It is assigned to one or more users.');
        }

        $permission->delete();

        return redirect()
            ->route('user-management.permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }
}
