<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\HappyStory;
use Redirect;
use Validator;

class HappystoriesController extends Controller
{
    
    public function index(Request $request)
    {
        $happy_stories    = HappyStory::get();
        // $happy_stories = $happy_stories->get();
        return view('admin.happy_stories.index', compact('happy_stories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $happy_stories    = HappyStory::get();
        return view('admin.happy_stories.create', compact('happy_stories'));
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
            $image->move(public_path('happy_story_image'), $fileName);
    
            // Save happy_story with image filename
            $happy_story                     = new HappyStory();
            $happy_story->name               = $request->name;
            $happy_story->description        = $request->description;
            $happy_story->image              = $fileName;
            $happy_story->save();
    
            return redirect()->route('happy-stories.index')->with('success', 'HappyStory has been added successfully');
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
        $happy_stories = HappyStory::findOrFail($id);
        return view('admin.happy_stories.edit',compact('happy_stories'));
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
        // dd($request->all());
        
        $happy_stories                     = HappyStory::findOrFail($request->happy_story_id);
        
        $happy_stories->name               = $request->name;
        $happy_stories->description        = $request->description;

        
        // Check if a new image is uploaded
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            $oldImagePath = public_path('happy_story_image/' . $happy_stories->image);
            if (file_exists($oldImagePath) && !empty($happy_stories->image)) {
                unlink($oldImagePath);
            }
    
            // Upload the new image
            $image    = $request->file('image');
            $fileName = date('YmdHis') . '.' . $image->extension();
            $image->move(public_path('happy_story_image'), $fileName);
    
            // Update the image field in the database
            $happy_stories->image = $fileName;
        }
    
        if ($happy_stories->save()) {
            return redirect()->route('happy-stories.index')->with('success', 'Happy story have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the happy stories details.');
        }
    }
    
    
    
    public function updateStatus(Request $request, $id)
    {
        $happy_story = HappyStory::findOrFail($id);
        $happy_story->active = $request->status;
        $happy_story->save();
    
        return response()->json([
            'success' => true,
            'message' => 'Happy story status updated successfully.',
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
        $happy_stories = HappyStory::findOrFail($id);
        
        if (!empty($happy_story->image)) {
            $imagePath = public_path('happy_story_image/' . $happy_story->image);
    
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    
        if ($happy_stories->delete()) {
            return redirect()->route('happy-stories.index')->with('success', 'Happy story have been deleted successfully.');
        } else {
            return back()->with('error', 'Failed to delete the happy stories.');
        }
    }

}
