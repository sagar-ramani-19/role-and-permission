<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PageUser;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class PageUserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $page_users = PageUser::select(['id', 'name', 'email', 'contact_number', 'page_followers', 'page_link']);
            return DataTables::of($page_users)
                ->addColumn('action', function ($row) {
                    return '
                        <button onclick="openEditModal(' . $row->id . ')" class="btn btn-warning btn-sm">Edit</button>
                        <button onclick="deletePageUser(' . $row->id . ')" class="btn btn-danger btn-sm">Delete</button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('pageusers.index');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'           => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s\'-.]+$/', 'unique:page_users,name'],
            'email'          => ['required', 'string', 'email', 'max:100', 'unique:page_users,email'],
            'contact_number' => ['required', 'regex:/^[6-9]\d{9}$/', 'unique:page_users,contact_number'],
            'page_followers' => ['required', 'string', 'min:0'], 
            'page_link'      => ['required', 'url', 'unique:page_users,page_link'],
        ], [
            'name.required' => 'The name field is required.',
            'name.regex' => 'The name format is invalid (only letters, spaces, hyphens, apostrophes, and dots are allowed).',
            'name.unique' => 'This name is already taken.',

            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',

            'contact_number.required' => 'The contact number field is required.',
            'contact_number.regex' => 'Enter a valid 10-digit Indian mobile number starting with 6-9.',
            'contact_number.unique' => 'This contact number is already used.',

            'page_followers.required' => 'The followers count field is required.',
            'page_followers.string' => 'Followers count must be a string.',
            'page_followers.min' => 'Followers count cannot be negative.',

            'page_link.required' => 'The page link field is required.',
            'page_link.url' => 'Please enter a valid URL.',
            'page_link.unique' => 'This page link is already used.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $page_followers = (int) str_replace(',', '', $request->page_followers);

        PageUser::create([
            'name' => $request->name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'page_followers' => $page_followers,
            'page_link' => $request->page_link,
        ]);

        return response()->json(['success' => 'User added successfully!']);
    }

    public function edit($id)
    {
        $page_user = PageUser::findOrFail($id);
        return response()->json($page_user);
    }

    public function update(Request $request, $id)
    {
        $page_user = PageUser::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'           => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s\'-.]+$/', 'unique:page_users,name,'.$id],
            'email'          => ['required', 'string', 'email', 'max:100', 'unique:page_users,email,'.$id],
            'contact_number' => ['required', 'regex:/^[6-9]\d{9}$/', 'unique:page_users,contact_number,'.$id],
            'page_followers' => ['required', 'string', 'min:0'], 
            'page_link'      => ['required', 'url', 'unique:page_users,page_link,'.$id],
        ], [
            'name.required' => 'The name field is required.',
            'name.regex' => 'The name format is invalid (only letters, spaces, hyphens, apostrophes, and dots are allowed).',
            'name.unique' => 'This name is already taken.',

            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',

            'contact_number.required' => 'The contact number field is required.',
            'contact_number.regex' => 'Enter a valid 10-digit Indian mobile number starting with 6-9.',
            'contact_number.unique' => 'This contact number is already used.',

            'page_followers.required' => 'The followers count field is required.',
            'page_followers.string' => 'Followers count must be a string.',
            'page_followers.min' => 'Followers count cannot be negative.',

            'page_link.required' => 'The page link field is required.',
            'page_link.url' => 'Please enter a valid URL.',
            'page_link.unique' => 'This page link is already used.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $page_followers = (int) str_replace(',', '', $request->page_followers);

        $page_user->update([
            'name' => $request->name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'page_followers' => $page_followers,
            'page_link' => $request->page_link,
        ]);

        return response()->json(['success' => 'User updated successfully!']);
    }

    public function destroy($id)
    {
        PageUser::destroy($id);
        return response()->json(['success' => 'User deleted successfully!']);
    }
}
