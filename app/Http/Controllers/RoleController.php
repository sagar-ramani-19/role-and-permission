<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roles;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Permission;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {         
            $roles = Roles::with('permissions')->select(['id', 'name']); 

            return DataTables::of($roles)
                ->addColumn('permissions', function ($row) {
                    return $row->permissions->map(function ($permission) {
                        return ['id' => $permission->id, 'name' => $permission->name];
                    })->toArray();  
                })
                ->addColumn('action', function ($row) {
                    return '
                        <button onclick="openEditModal(' . $row->id . ')" class="btn btn-warning btn-sm">Edit</button>
                        <button onclick="deleteRole(' . $row->id . ')" class="btn btn-danger btn-sm">Delete</button>';
                })
                ->rawColumns(['action']) 
                ->make(true);

        }

        $permissions = \App\Models\Permission::all(); 
        return view('roles.index', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'permissions' => is_string($request->permissions) ? json_decode($request->permissions, true) : $request->permissions
        ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'required|array',  
            'permissions.*' => 'exists:permissions,id' 
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $role = Roles::create(['name' => $request->name]);

        $role->permissions()->sync($request->permissions);

        return response()->json(['success' => 'Role added successfully!']);
    }

    public function edit($id)
    {
        $role = Roles::with('permissions')->findOrFail($id);
        return response()->json($role);
    }


    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:roles,name,' . $id,
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $role = Roles::findOrFail($id);
        $role->update(['name' => $request->name]);

        $role->permissions()->sync($request->permissions);

        return response()->json(['success' => 'Role updated successfully!']);
    }

    public function destroy($id)
    {
        Roles::destroy($id);
        return response()->json(['success' => 'Role deleted successfully!']);
    }
}