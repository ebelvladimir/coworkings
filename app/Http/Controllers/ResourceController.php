<?php

namespace App\Http\Controllers;

use App\Models\ContentPage;
use App\Models\ContentPageCategory;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resources = ContentPage::paginate(25)->items();
        $categories = ContentPageCategory::all();
        return Inertia::render('Admin/Resources', [
            'resourcesAll' => $resources,
            'categories' => $categories
        ]);

    }

    public function filter(ContentPageCategory $category)
    {
        return ContentPage::where('content_page_category_id', $category->id)->get();

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/ResourceEdit',[
            'categories' => ContentPageCategory::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
//        dd($request);
        $resource = new ContentPage();
        $resource->title = $request->input('title');
        $resource->content= $request->input('content');
        $resource->description = $request->input('description');
        $resource->content_page_category_id=$request->input('content_page_category_id');
        $resource->route=$request->input('route');
        $resource->save();

        return ['id' => $resource->id];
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
    public function edit(ContentPage $resource)
    {
        return Inertia::render('Admin/ResourceEdit', [
            'resource'=>$resource,
            'categories' => ContentPageCategory::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ContentPage $resource)
    {
//        dd($request,$resource);
        $resource->title = $request->input('title');
        $resource->content= $request->input('new_content');
        $resource->description = $request->input('description');
        $resource->content_page_category_id=$request->input('content_page_category_id');
        $resource->route=$request->input('route');

        $resource->save();
    }
    public function addFile(Request $request)
    {
        $item = $request->file('upload');
        $path = $item->store("articles", 'public');

//        $file = new File();

//        $file->name = $item->getClientOriginalName();
//        $file->user_id=Auth::id();
//        $file->path = $path;
//        $file->type = Storage::disk('public')->mimeType($path);
//        $file->size = Storage::disk('public')->size($path);
//        $file->save();

        return json_encode([
            'url' => Storage::url($path)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
