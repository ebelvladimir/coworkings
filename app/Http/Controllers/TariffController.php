<?php

namespace App\Http\Controllers;

use App\Models\Coworkings\Coworking;
use App\Models\Coworkings\Tariff;
use App\Models\Partner;
use Illuminate\Http\Request;

class TariffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Partner $partner = null, Coworking $coworking = null)
    {
        if ($partner) {
            return $partner->tariffs->slice(0, 4);
        } elseif ($coworking) {
            return $coworking->tariffs->slice(0, 4);
        }
    }
    public function all(Partner $partner = null, Coworking $coworking = null)
    {
        if ($partner) {
            return $partner->tariffs;
        } elseif ($coworking) {
            return $coworking->tariffs;
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, Partner $partner)
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Partner $partner)
    {
        if ($request->user()->cannot('Update', $partner)) {
            abort(403);
        }
        $tariff = new Tariff();
        $tariff->coworking_id = $request->input('coworking_id');
        $tariff->partner_id = $partner->id;
        $tariff->name = $request->input('name');
        $tariff->price = $request->input('price');
        $tariff->description = $request->input('description');
        $tariff->minutes_count = $request->input('minutes_count');
        $tariff->min_minutes = $request->min_minutes;
        $tariff->max_minutes = $request->max_minutes;

        $partner->tariffs()->save($tariff);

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
    public function update(Request $request, Partner $partner, Tariff $tariff)
    {
        if ($request->user()->cannot('update', $partner)) {
            abort(403);
        }
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'minutes_count' => 'required',
        ]);

        $tariffEdit = $tariff;
        $tariffEdit->name = $request->input('name');
        $tariffEdit->price = $request->input('price');
        $tariffEdit->description = $request->input('description');
        $tariffEdit->minutes_count = $request->input('minutes_count');
        $tariffEdit->min_minutes = $request->min_minutes;
        $tariffEdit->max_minutes = $request->max_minutes;
        $tariffEdit->save();
//        dd($request,$tariff);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
