<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\PermissionRequest;

class PermissionController extends Controller
{

    public function __construct(){

    }
    /**
     * Display a listing of the resource.
     *         $this->middleware('can:edit permission')->only('edit', 'update');
        $this->middleware('can:add permission')->only('create', 'store');
        $this->middleware('can:show permission')->only('show');
        $this->middleware('can:delete permission')->only('destroy');
     */
    public function index()
    {
       $permissions = Permission::all();
       return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
       return view('permissions.create');
    }

    public function store(PermissionRequest $request)
    {
       Permission::create($request->validated());
       return redirect()->route('permissions.index')->with('success', 'تمت اضافة الصلاحية بنجاح');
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
        return redirect()->route('permissions.index')->with('success', 'تمت تعديل الصلاحية بنجاح');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'تمت حذف الصلاحية بنجاح');
    }
}
