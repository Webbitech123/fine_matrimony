<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Mail;
use PDF;

use App\Models\Address;
use App\Models\User;
use App\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::latest()->get();
        return view('admin.role.index', compact('roles'));
    }
    
    public function add(Request $request)
    {
        $role = Role::latest()->get();
        return view('admin.role.add', compact('role'));
    }
    
    public function store(Request $request)
    {
        try {
            // Store role in roles table
            $role = Role::create(['name' => $request->name]);
    
            // Attach permissions in role_has_permissions table
            foreach ($request->permissions as $permission_id) {
                DB::table('role_has_permissions')->insert([
                    'role_id' => $role->id,
                    'permission_id' => $permission_id,
                ]);
            }
    
            return redirect()->back()->with('success', 'Role created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    
    
    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        return view('admin.role.edit', compact('role'));
    }
    
    public function update(Request $request, $id) 
    {
        try {
            $role = Role::findOrFail($id);
            $role->update(['name' => $request->name]);
    
            // Ensure permissions exist in the request
            $permissions = $request->permissions ?? [];
            $role->permissions()->sync($permissions);
    
            return redirect()->route('role.index')->with('success', 'Role details have been updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }


    
    public function destroy($id)
    {
        $role = User::findOrFail($id);
        
        if (!empty($role->photo)) {
            $imagePath = public_path('profile_images/' . $role->photo);
    
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    
        if ($role->delete()) {
            return redirect()->route('role.index')->with('success', 'role have been deleted successfully.');
        } else {
            return back()->with('error', 'Failed to delete the packages.');
        }
    }
    
    
    

    
}