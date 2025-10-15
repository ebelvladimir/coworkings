<?php

namespace App\Http\Controllers;

use App\Models\Workspaces\WorkspaceProperty;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class WorkspacePropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $request->validate([
            'key' => 'required|unique:coworking_properties,key|regex:/^[a-zA-Z-]+$/',
            'name' => 'required',
            'type' => ['required', Rule::in(['boolean', 'select', 'text'])],
            'variants' => 'array:boolean,select',
            'variants.select.0' => 'required_if:type,select',
            'variants.boolean.true' => 'required_if:type,boolean',
            'variants.boolean.false' => 'required_if:type,boolean'
        ]);

        $property = new WorkspaceProperty();
        $property->key = $request->input('key');
        $property->name = $request->input('name');
        $property->description = $request->input('description');
        $property->type = $request->input('type');
        $property->variants = json_encode($request->input('variants'));
        $property->save();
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
    public function update(Request $request, WorkspaceProperty $workspaceProperty)
    {
        // TODO: Свойства рабочих мест: Надо чтобы при изменении вариантов значений поля для boolean все существующие со старым значением менялись на новое

        $request->validate([
            'name' => 'required',
            'type' => ['required', Rule::in(['boolean', 'select', 'text'])],
            'variants' => 'array:boolean,select',
            'variants.select.0' => 'required_if:type,select',
            'variants.boolean.true' => 'required_if:type,boolean',
            'variants.boolean.false' => 'required_if:type,boolean'
        ]);

        $property = $workspaceProperty;
        $property->name = $request->input('name');
        $property->description = $request->input('description');
        $property->type = $request->input('type');
        $property->variants = json_encode($request->input('variants'));
        $property->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
