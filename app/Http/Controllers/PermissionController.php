<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $permissions = Permission::select(['id', 'name', 'created_at']);
            return DataTables::of($permissions)
                ->addColumn('action', function ($row) {
                    return '
                        <button onclick="openEditModal(' . $row->id . ')" class="btn btn-warning btn-sm">Edit</button>
                        <button onclick="deletePermission(' . $row->id . ')" class="btn btn-danger btn-sm">Delete</button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('permissions.index');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:permissions,name',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        Permission::create(['name' => $request->name]);
        return response()->json(['success' => 'Permission added successfully!']);
    }

    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        return response()->json($permission);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:permissions,name,'.$id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $permission = Permission::findOrFail($id);
        $permission->update(['name' => $request->name]);

        return response()->json(['success' => 'Permission updated successfully!']);
    }

    public function destroy($id)
    {
        Permission::destroy($id);
        return response()->json(['success' => 'Permission deleted successfully!']);
    }
}