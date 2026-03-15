<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\RoleRequest;

class RoleController extends Controller
{
    public function __construct(){

    }

    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return view('roles.index', compact('roles', 'permissions'));
    }


    public function create()
    {
        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }

    public function store(RoleRequest $request)
    {
        $validatedData = $request->validated();
        $role = Role::create(['name' => $validatedData['name']]);
        $permissions = Permission::whereIn('id', $validatedData['permissions'])->get(['id'])->pluck('id');
        $role->syncPermissions($permissions);
        return redirect()->route('roles.index')->with('success', 'Role added successfully');

    }

    public function show(Role $role)
    {
        return view('roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(RoleRequest $request, Role $role)
    {
        $validatedData = $request->validated();
        $role->update(['name' => $validatedData['name']]);
        $permissions = Permission::whereIn('id', $validatedData['permissions'])->get(['id'])->pluck('id');
        $role->syncPermissions($permissions);
        return redirect()->route('roles.index')->with('success', 'The role has been modified successfully.');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'The role has been deleted.');
    }
}
