<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Package;
use Redirect;
use Validator;

class PackageController extends Controller
{
    
    public function index(Request $request)
    {
        $packages    = Package::get();
        // $packages = $packages->get();
        return view('admin.packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $packages    = Package::get();
        return view('admin.packages.create', compact('packages'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // print_r($request->all()); exit();
        // Check if the image is present and valid
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $fileName = date('YmdHis') . '.' . $image->extension();
            $image->move(public_path('package_image'), $fileName);
    
            // Save package with image filename
            $package                     = new Package();
            $package->name               = $request->name;
            $package->price              = $request->price;
            $package->express_interest   = $request->express_interest;
            $package->contact_view       = $request->contact_view;
            $package->daily_contact_view = $request->daily_contact_view;
            $package->horoscope_view     = $request->horoscope_view;
            $package->gallery_image_view = $request->gallery_image_view;
            $package->auto_profile_match = $request->auto_profile_match;
            $package->validity           = $request->validity;
            $package->image              = $fileName;
            $package->save();
    
            return redirect()->route('packages.index')->with('success', 'Package has been added successfully');
        } else {
            return back()->withErrors(['image' => 'There was an issue with the image upload.']);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $packages = Package::findOrFail($id);
        return view('admin.packages.edit',compact('packages'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        
        $packages                     = Package::findOrFail($request->package_id);
        
        $packages->name               = $request->name;
        $packages->price              = $request->price;
        $packages->express_interest   = $request->express_interest;
        $packages->contact_view       = $request->contact_view;
        $packages->daily_contact_view = $request->daily_contact_view;
        $packages->horoscope_view     = $request->horoscope_view;
        $packages->gallery_image_view = $request->gallery_image_view;
        $packages->auto_profile_match = $request->auto_profile_match;
        $packages->validity           = $request->validity;

        
        // Check if a new image is uploaded
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            $oldImagePath = public_path('package_image/' . $packages->image);
            if (file_exists($oldImagePath) && !empty($packages->image)) {
                unlink($oldImagePath);
            }
    
            // Upload the new image
            $image    = $request->file('image');
            $fileName = date('YmdHis') . '.' . $image->extension();
            $image->move(public_path('package_image'), $fileName);
    
            // Update the image field in the database
            $packages->image = $fileName;
        }
    
        if ($packages->save()) {
            return redirect()->route('packages.index')->with('success', 'Package have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the packages details.');
        }
    }
    
    
    
    public function updateStatus(Request $request, $id)
    {
        $package = Package::findOrFail($id);
        $package->active = $request->status;
        $package->save();
    
        return response()->json([
            'success' => true,
            'message' => 'Package status updated successfully.',
        ]);
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $packages = Package::findOrFail($id);
        
        if (!empty($package->image)) {
            $imagePath = public_path('package_image/' . $package->image);
    
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    
        if ($packages->delete()) {
            return redirect()->route('packages.index')->with('success', 'Package have been deleted successfully.');
        } else {
            return back()->with('error', 'Failed to delete the packages.');
        }
    }

}
