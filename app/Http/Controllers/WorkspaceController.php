<?php

namespace App\Http\Controllers;

use App\Models\Coworkings\Coworking;
use App\Models\Coworkings\CoworkingProperty;
use App\Models\Coworkings\CoworkingPropertyValue;
use App\Models\File;
use App\Models\Partner;
use App\Models\Workspaces\Workspace;
use App\Models\Workspaces\WorkspaceProperty;
use App\Models\Workspaces\WorkspacePropertyValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WorkspaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Partner $partner, Coworking $coworking)
    {
        $workspaces = $coworking->workspaces()->with(['tariffs', 'cover'])->get()->each(function (&$workspace){
            $workspace->tariffsIds = collect($workspace->tariffs)->pluck('id')->toArray();
        });
        return $workspaces;
    }

    public function userIndex(Coworking $coworking)
    {
        return $coworking->workspaces()
            ->with(['tariffs']) // Загружаем все поля тарифов
            ->cursorPaginate(6);
    }

    public function userShow(Workspace $workspace)
    {
        $workspace->load(['files', 'tariffs', 'properties']);
        return $workspace;
    }

    public function getProperties(Partner $partner, Coworking $coworking, Workspace $workspace)
    {
        $properties = [];
        $filledIds = [];
        collect($workspace->properties()->with(['fullProperty'])->get())->each(function ($property) use (&$properties, &$filledIds){
            $properties[] = [
                'name' => $property->fullProperty->name,
                'value' => $property->value,
                'property' => $property->fullProperty
            ];
            $filledIds[] = $property->coworking_property_id;
        });
        collect(WorkspaceProperty::whereNotIn('id', $filledIds)->get())->each(function ($property) use (&$properties){
            $properties[] = [
                'name' => $property->name,
                'value' => null,
                'property' => $property
            ];
        });

        return $properties;
    }

    public function getFiles(Request $request, Partner $partner, Coworking $coworking, Workspace $workspace)
    {
        return $workspace->files()->wherePivotIn('type', ['cover', 'gallery'])->get();
    }

    public function deleteFile(Request $request, Partner $partner, Coworking $coworking, Workspace $workspace, File $file)
    {
        return $file->delete();
    }

    public function toggleFileType(Request $request, Partner $partner, Coworking $coworking, Workspace $workspace, File $file)
    {
        $file = $workspace->files()->where('file_id', $file->id)->first();
        if($file->pivot->type == 'gallery') {
            $file->pivot->type = 'cover';
            $workspace->files()->wherePivot('type', 'cover')->get()->each(function ($item){
                $item->pivot->type = 'gallery';
                $item->pivot->save();
            });
        }else{
            $file->pivot->type = 'gallery';
        }
        $file->pivot->save();
    }

    public function addFile(Request $request, Partner $partner, Coworking $coworking, Workspace $workspace)
    {
        if ($request->user()->cannot('update', $coworking)) {
            abort(403);
        }

        $request->validate([
            // 'type' => 'required|string',
            'file' => 'required|file|image'
        ]);

        $path = $request->file('file')->store("partners/$partner->id/coworkings/$coworking->id/workspaces/$workspace->id", 'public');
        $file_db = new File();
        $file_db->user_id = Auth::id();
        $file_db->name = $request->file('file')->getClientOriginalName();
        $file_db->path = $path;
        $file_db->type = Storage::disk('public')->mimeType($path);
        $file_db->size = Storage::disk('public')->size($path);
        $file_db->save();
        $file_db->url;

        // $workspace->files()->wherePivot('type', $request->input('type'))->delete();
        $workspace->files()->attach($file_db->id, ['type' => 'gallery']);

        return $file_db;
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
    public function store(
        Request $request,
        Partner $partner,
        Coworking $coworking
    ): void
    {
        $request->validate([
            'name' => 'required',
        ]);

        $workspace = new Workspace();
        $workspace->name = $request->input('name');
        $workspace->description = $request->input('description');
        $workspace->is_available = true;
        $coworking->workspaces()->save($workspace);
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        Partner $partner,
        Coworking $coworking,
        Workspace $workspace
    )
    {
        $request->validate([
            'name' => 'required',
        ]);

        $workspace->name = $request->input('name');
        $workspace->description = $request->input('description');
        $workspace->is_available = true;
        $workspace->save();
        $workspace->tariffs()->sync($request->input('tariffsIds'));


        foreach ($request->input('properties') as $property){
            $property = (object) $property;
            $property->property = (object) $property->property;
            if($property->value != null){
                WorkspacePropertyValue::updateOrCreate(
                    ['property_id' => $property->property->id, 'workspace_id' => $workspace->id],
                    ['value' => $property->value]
                );
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyWorkspace(Partner $partner, Coworking $coworking, Workspace $workspace)
    {
        // Проверка прав доступа
        // if (Auth::user()->cannot('delete', $workspace)) {
        //     abort(403);
        // }

        try {
            // Удаляем связанные файлы
            $workspace->files()->detach();
            
            // Удаляем свойства
            WorkspacePropertyValue::where('workspace_id', $workspace->id)->delete();
            
            // Удаляем связи с тарифами
            $workspace->tariffs()->detach();
            
            // Удаляем сам workspace
            $workspace->delete();

            return response()->json([
                'message' => 'Рабочее место успешно удалено',
                'success' => true
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ошибка при удалении рабочего места',
                'error' => $e->getMessage(),
                'success' => false
            ], 500);
        }
    }
}
