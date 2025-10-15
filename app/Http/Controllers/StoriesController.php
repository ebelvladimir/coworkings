<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class StoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Admin/Stories', [
                'stories'=>Story::all()->append(['story']),
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/StoryEdit',[

        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Story $story)
    {
        $story = new Story();
        $story->title = $request->input('title');
        $story->content= $request->input('content');
        $story->save();

        return ['id' => $story->id];
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Story $story)
    {
        $story->files;
        $story->append(['story']);
        return Inertia::render('Admin/StoryEdit', [
            'story'=>$story,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Story $story)
    {
        $story->title = $request->input('title');
        $story->content= $request->input('new_content');

        $story->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function addFile(Request $request, Story $story)
    {
//        if ($request->user()->cannot('update', $coworking)) {
//            abort(403);
//        }

        $request->validate([
            'type' => 'required|string',
            'file' => 'required|file'
        ]);
        $path = $request->file('file')->store("stories", 'public');
        $file_db = new File();
        $file_db->user_id = Auth::id();
        $file_db->name = $request->file('file')->getClientOriginalName();
        $file_db->path = $path;
        $file_db->type = Storage::disk('public')->mimeType($path);
        $file_db->size = Storage::disk('public')->size($path);
        $file_db->save();
        $file_db->url;

        $story->files()->wherePivot('type', 'story')->delete();
        $story->files()->attach($file_db->id, ['type' => 'story']);

        return $file_db;
    }
}
