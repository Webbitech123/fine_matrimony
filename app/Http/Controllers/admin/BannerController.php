<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Banner;
use Redirect;
use Validator;

class BannerController extends Controller
{
    
    public function index(Request $request)
    {
        $banners    = Banner::latest();
        $banners = $banners->get();
        return view('admin.banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate inputs, including image
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:0,1',
        ]);
    
        // Check if the image is present and valid
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $fileName = date('YmdHis') . '.' . $image->extension();
            $image->move(public_path('banner_image'), $fileName);
    
            // Save banner with image filename
            $banner = new Banner();
            $banner->banner_link = $request->banner_link;
            $banner->image = $fileName;
            $banner->status = $request->status;
            $banner->save();
    
            return redirect()->route('banners.index')->with('success', 'Banner has been added successfully');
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
        $banners = Banner::findOrFail(decrypt($id));
        return view('admin.banners.edit',compact('banners'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $banners                = Banner::findOrFail($id);
        
        $banners->banner_link   = $request->banner_link;
        $banners->status        = $request->status;
        
        // Check if a new image is uploaded
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            $oldImagePath = public_path('banner_image/' . $banners->image);
            if (file_exists($oldImagePath) && !empty($banners->image)) {
                unlink($oldImagePath);
            }
    
            // Upload the new image
            $image    = $request->file('image');
            $fileName = date('YmdHis') . '.' . $image->extension();
            $image->move(public_path('banner_image'), $fileName);
    
            // Update the image field in the database
            $banners->image = $fileName;
        }
    
        if ($banners->save()) {
            return redirect()->route('banners.index')->with('success', 'Banner have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the banners details.');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $banners = Banner::findOrFail($id);
        
        if (!empty($banner->image)) {
            $imagePath = public_path('banner_image/' . $banner->image);
    
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    
        if ($banners->delete()) {
            return redirect()->route('banners.index')->with('success', 'Banner have been deleted successfully.');
        } else {
            return back()->with('error', 'Failed to delete the banners.');
        }
    }

}
