<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $allPartnerIds = $request->user()->getAllPartnerIds();
        // $role = $request->user()->getRole();
        if ($request->user()->cannot('viewAny', Partner::class) && empty($allPartnerIds)) {
            abort(403);
        }
        // If user has specific partner restrictions, apply them
        $query = Partner::query();
        if (!empty($allPartnerIds)) {
            $query->whereIn('id', $allPartnerIds);
        }
        
        return Inertia::render('Admin/Partners/Partners', [
            'partners' => $query->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        if ($request->user()->cannot('create', Partner::class)) {
            abort(403);
        }
        return Inertia::render('Admin/Partners/PartnerEdit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->user()->cannot('create', Partner::class)) {
            abort(403);
        }
        $partner = new Partner();
        $partner->name = $request->input('name');
        $partner->org_name = $request->input('org_name');
        $partner->inn = $request->input('inn');
        $partner->description = $request->input('description');
        $partner->requisites = json_encode($request->input('requisites'));
        $partner->save();

        return response()->json([
            'success' => true,
            'partner_id' => $partner->id
        ]);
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
    public function edit(Request $request, Partner $partner)
    {
        if ($request->user()->cannot('update', $partner)) {
            abort(403);
        }
        return Inertia::render('Admin/Partners/PartnerEdit', [
            'partner' => $partner
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partner $partner)
    {
        if ($request->user()->cannot('update', $partner)) {
            abort(403);
        }
        $partner->name = $request->input('name');
        $partner->org_name = $request->input('org_name');
        $partner->inn = $request->input('inn');
        $partner->description = $request->input('description');
        $partner->requisites = json_encode($request->input('requisites'));
        $partner->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Partner $partner)
    {
        if ($request->user()->cannot('delete', $partner)) {
            abort(403);
        }
    }
}
