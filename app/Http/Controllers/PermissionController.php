<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:superadmin|admin', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }
    // This method will show permissions page
    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'DESC')->paginate(10);
        return view(
            'permissions.list',
            [
                'permissions' => $permissions
            ]
        );
    }
    // This method will show create permissions page
    public function create()
    {
        return view('permissions.create');
    }
    // This method will insert a permission in DB
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions|min:3',
            'type' => 'required|in:system,course'
        ]);

        if ($validator->passes()) {
            Permission::create([
                'name' => $request->name,
                'type' => $request->type
            ]);
            return redirect()->route('permissions.index')->with('success', 'Permission added successfully');
        } else {
            return redirect()->route('permissions.create')->withInput()->withErrors($validator);
        }
    }
    // This method will show edit permissions page
    public function edit($id)
    {
        $permission = Permission::findOrfail($id);
        return view('permissions.edit', [
            'permission' => $permission
        ]);
    }
    // This method will update a permission
    public function update($id, Request $request)
    {
        $permission = Permission::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3|unique:permissions,name, ' . $id . ' ,id',
            'type' => 'required|in:system,course'
        ]);

        if ($validator->passes()) {
            // Permission::create(['name' => $request->name]);
            $permission->name = $request->name;
            $permission->type = $request->type;
            $permission->save();
            return redirect()->route('permissions.index')->with('success', 'Permission updated successfully');
        } else {
            return redirect()->route('permissions.edit', $id)->withInput()->withErrors($validator);
        }
    }
    // This method will delete a permission in DB
    public function destroy(Request $request)
    {
        $id = $request->id;
        $permission = Permission::find($id);

        if ($permission == null) {
            session()->flash('error', 'Permission not found.');
            return response()->json([
                'status' => false,
            ]);
        }
        $permission->delete();
        session()->flash('success', 'Permission deleted successfully.');
        return response()->json([
            'status' => true,
        ]);
    }
}
