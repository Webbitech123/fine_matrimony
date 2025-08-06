<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Dompdf\Dompdf;
use Mail;
use PDF;

use App\Models\Address;
use App\Models\Staff;
use App\Models\User;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $staffs = User::where('user_type', 'staff')->where('deleted', '0')->latest()->get();
        return view('admin.staff.index', compact('staffs'));
    }
    
    public function add(Request $request)
    {
        $staff = User::where('user_type', 'staff')->where('deleted', '0')->latest()->first();
        return view('admin.staff.add', compact('staff'));
    }
    
    public function store(Request $request)
    {
        // dd($request->all());
        
        $staff = new User();
        $staff->name          = $request->name;
        $staff->phone         = $request->phone;
        $staff->email         = $request->email;
        
        $image = $request->file('image'); 
        if ($image) { 
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('profile_images'), $imageName);
            $photo = $imageName;  
        } else {
            $photo = null;
        }

        
        $staff->photo         = $photo;
        $staff->password      = Hash::make($request->phone);
        $staff->user_type     = 'staff';
        $staff->save();
        
        $role          = new Staff();
        $role->user_id = $staff->id;
        $role->role_id = $request->role;
        $role->save();
        
        $address              = new Address();
        $address->user_id     = $staff->id;
        $address->country_id  = $request->country;
        $address->state_id    = $request->state;
        $address->city_id     = $request->city;
        $address->location_id = $request->location;
        $address->pincode     = $request->pincode;
        $address->user_type   = 'staff';
        $address->type        = 'permanent';
        $address->save();
        
        $email = new \stdClass(); 

        $email->user_name = $staff->email;
        $email->user_password = $staff->phone;
        $email->login_url = url('/admin');
        
        Mail::send('emails.staff_register', ['email' => $email], function ($message) use ($email) {
            $message->from('preetha.webbitech@gmail.com', 'Matrimony')
                ->to($email->user_name)
                ->subject('Registration Successful');
        });

        
        return redirect()->route('staff.index')->with('success', 'Staff has been added successfully');
    }
    
    
    public function edit($id)
    {
        $staff = User::findOrFail($id);
        return view('admin.staff.edit',compact('staff'));
    }
    
    public function update(Request $request)
    {
        
        $staff                = User::findOrFail($request->staff_id);
        
        $staff->name          = $request->name;
        $staff->phone         = $request->phone;
        $staff->email         = $request->email;
        
        $image = $request->file('image'); 
        if ($image) { 
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('profile_images'), $imageName);
            $photo = $imageName;  
            $staff->photo         = $photo;
        } 

        
        
        $staff->user_type     = 'staff';
        $staff->save();
        
        $role          = Staff::where('user_id',$request->staff_id)->first();
        $role->user_id = $request->staff_id;
        $role->role_id = $request->role;
        $role->save();
        
        $address              = Address::where('user_type','staff')->where('deleted','0')->where('user_id',$request->staff_id)->first();
        $address->user_id     = $staff->id;
        $address->country_id  = $request->country;
        $address->state_id    = $request->state;
        $address->city_id     = $request->city;
        $address->location_id = $request->location;
        $address->pincode     = $request->pincode;
        $address->user_type   = 'staff';
        $address->type        = 'permanent';
        $address->save();
        
        return redirect()->route('staff.index')->with('success', 'Staff details have been updated successfully.');
        
    }
    
    public function destroy($id)
    {
        $staff = User::findOrFail($id);
        
        if (!empty($staff->photo)) {
            $imagePath = public_path('profile_images/' . $staff->photo);
    
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    
        if ($staff->delete()) {
            return redirect()->route('staff.index')->with('success', 'Staff have been deleted successfully.');
        } else {
            return back()->with('error', 'Failed to delete the packages.');
        }
    }
    
    
    

    
}