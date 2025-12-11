<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // mengambil story yang dikelompokkan per user
        $stories = Story::with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('user_id');

        return view('story.index', compact('stories'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'story' => 'required|file|mimes:jpg,jpeg,png,mp4,mov|max:100000'
        ]);

        $filePath = $request->file('story')->store('stories', 'public');

        Story::create([
            'user_id' => auth()->id(),
            'file'    => $filePath,
            'type'    => $request->file('story')->getClientOriginalExtension() === 'mp4' ? 'video' : 'image'
        ]);

        return back()->with('success', 'Story berhasil diupload!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Story $story)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Story $story)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Story $story)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Story $story)
    {
        //
    }
}
