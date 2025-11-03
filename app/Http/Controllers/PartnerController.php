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
    /* 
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
    } */

    public function index(Request $request)
    {
        $allPartnerIds = $request->user()->getAllPartnerIds();
        
        if ($request->user()->cannot('viewAny', Partner::class) && empty($allPartnerIds)) {
            abort(403);
        }

        $query = Partner::query();
        if (!empty($allPartnerIds)) {
            $query->whereIn('id', $allPartnerIds);
        }

        // Загружаем отношения сразу с пагинацией
        $partners = $query->with(['coworkings' => function($query) {
                $query->select('id', 'partner_id', 'name')
                    ->withCount('workspaces');
            }])
            ->withCount('coworkings')
            ->paginate(15);

        // Считаем общее количество рабочих мест для каждого партнера
        $partnersData = $partners->through(function ($partner) {
            $totalWorkspaces = $partner->coworkings->sum('workspaces_count');

            return [
                'id' => $partner->id,
                'name' => $partner->name,
                'email' => $partner->email,
                'phone' => $partner->phone,
                'is_active' => $partner->is_active,
                'created_at' => $partner->created_at,
                'updated_at' => $partner->updated_at,
                'coworkings_count' => $partner->coworkings_count,
                'workspaces_count' => $totalWorkspaces,
                'org_name' => $partner->org_name,
                'inn' => $partner->inn,
                'coworkings' => $partner->coworkings->map(function($coworking) {
                    return [
                        'id' => $coworking->id,
                        'name' => $coworking->name,
                        'is_active' => $coworking->is_active,
                        'workspaces_count' => $coworking->workspaces_count,
                    ];
                })
            ];
        });

        return Inertia::render('Admin/Partners/Partners', [
            'partners' => $partnersData,
            'is_admin' => empty($allPartnerIds)
        ]);
    }

    public function is_admin(Request $request)
    {        
        return $request->user()->can('viewAny', Partner::class);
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
