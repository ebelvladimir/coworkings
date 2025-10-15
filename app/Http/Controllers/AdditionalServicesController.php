<?php

namespace App\Http\Controllers;

use App\Models\Coworkings\AdditionalService;
use App\Models\Coworkings\Coworking;
use App\Models\Partner;
use Illuminate\Http\Request;

class AdditionalServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Partner $partner=null,Coworking $coworking=null)
    {
        if($partner){
            return $partner->additionalServices->slice(0, 5);
        }elseif($coworking){
            return $coworking->additionalServices->slice(0, 5);
        }
    }
    public function all(Partner $partner=null,Coworking $coworking=null)
    {
        if($partner){
            return $partner->additionalServices;
        }elseif($coworking){
            return $coworking->additionalServices;
        }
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
    public function store(Request $request, Partner $partner)
    {
        if ($request->user()->cannot('update', $partner)) {
            abort(403);
        }
//        dd($request);
        $request->validate([
            'name' => 'required',
            'name_in_receipt' => 'required',
            'price' => 'required',
            'type' => 'required',
        ]);

        $service = new AdditionalService();
        $service->coworking_id = $request->input('coworking_id');
        $service->partner_id = $partner->id;
        $service->name = $request->input('name');
        $service->name_in_receipt = $request->input('name_in_receipt');
        $service->price = $request->input('price');
        $service->type = $request->input('type');
        $service->description = $request->input('description');
        $service->save();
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
    public function update(Request $request,  Partner $partner,AdditionalService $service)
    {
        if ($request->user()->cannot('update', $partner)) {
            abort(403);
        }
        $request->validate([
            'name' => 'required',
            'name_in_receipt' => 'required',
            'price' => 'required',
            'type' => 'required',
        ]);

        $service->name = $request->input('name');
        $service->name_in_receipt = $request->input('name_in_receipt');
        $service->price = $request->input('price');
        $service->type = $request->input('type');
        $service->description = $request->input('description');
        $service->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
