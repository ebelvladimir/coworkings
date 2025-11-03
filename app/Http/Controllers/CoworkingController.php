<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Coworkings\Coworking;
use App\Models\Coworkings\CoworkingProperty;
use App\Models\Coworkings\CoworkingPropertyValue;
use App\Models\File;
use App\Models\MetroStation;
use App\Models\Partner;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CoworkingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Partner $partner)
    { 
        $query = Coworking::query();
        $coworkingIds = $request->user()->getAllCoworkingIds();
        $allPartnerIds = $request->user()->getAllPartnerIds();
        
        if ($request->user()->cannot('viewAny', Partner::class)) {
            if (!empty($coworkingIds)) {
                $query->whereIn('id', $coworkingIds);
            } elseif (!empty($allPartnerIds)) {
                $query->whereIn('partner_id', $allPartnerIds);
            } else {
                $query->whereRaw('1 = 0'); // Ничего не показывать
            }
        }
        // Если can viewAny - без ограничений
        
        $coworkings = $query->get();
        
        return $coworkings->append(['card']);
    }

    public function clientQuery(Request $request)
    {
        $request->validate([
            'city_id' => 'required_with:metro_station_id'
        ]);

        $city_id = $request->input('city_id');
        $metro = $request->input('metro_station_id');
        $name = $request->input('name');
        $filters = $request->input('filters', []);

        \Log::info('Client query filters:', [
            'filters' => $filters,
            'city_id' => $city_id,
            'metro' => $metro,
            'name' => $name
        ]);

        $query = Coworking::where('is_available', 1)
            ->when($city_id, function (Builder $query, $city_id) {
                $query->where('city_id', $city_id);
            })
            ->when($metro, function (Builder $query, $metro) {
                $query->where('metro_station_id', $metro);
            })
            ->when($name, function (Builder $query, $name) {
                $query->where('name', 'like', "%{$name}%");
            })
            ->when(!empty($filters), function (Builder $query) use ($filters) {
                \Log::info('Applying filters:', $filters);
                
                foreach ($filters as $filter) {
                    $query->whereHas('properties', function (Builder $propertyQuery) use ($filter) {
                        $propertyQuery->where('key', $filter)
                                    ->where(function (Builder $valueQuery) {
                                        $valueQuery->where('value', 'true')
                                                ->orWhere('value', '1')
                                                ->orWhere('value', 'yes');
                                    });
                    });
                }
            })
            ->with(['properties' => function ($query) {
                // Загружаем только активные свойства (со значением true)
                $query->where(function ($q) {
                    $q->where('value', 'true')
                    ->orWhere('value', '1')
                    ->orWhere('value', 'yes');
                })->select([
                    'coworking_property_values.id',
                    'coworking_property_values.key',
                    'coworking_property_values.value',
                    'coworking_property_values.coworking_property_id',
                    'coworking_property_values.coworking_id'
                ]);
            }, 'properties.property' => function ($query) {
                // Загружаем информацию о свойстве (название, описание и т.д.)
                $query->select([
                    'id',
                    'name',
                    'description',
                    'type',
                    'variants',
                    'key'
                ]);
            }]);

        \Log::info('SQL query:', ['sql' => $query->toSql()]);

        $coworkings = $query->get()->append(['card', 'minimalTariff']);

        // Логируем результат для отладки
        \Log::info('Found coworkings:', [
            'count' => $coworkings->count(),
            'properties_sample' => $coworkings->first() ? $coworkings->first()->properties->toArray() : 'No coworkings'
        ]);

        return $coworkings;
    }

    public function search(Request $request)
    {
        return collect(Coworking::search($request->input('name'))->where('city_id', $request->input('city_id'))->get())->map(function ($item, int $key) {
            return $item->only(['name', 'id']);
        });
    }

    /**
     * Show the form for creating a new resource.
    */
    public function create(Request $request, Partner $partner) 
    {
        // if ($ 
        return Inertia::render('Admin/CoworkingEdit', [
            'partnerId' => $partner->id,
            'cities' => City::all(),
            'metro' => MetroStation::all()->groupBy('city_id'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Partner $partner)
    {
        // if ($request->user()->cannot('create', Coworking::class)) {
        //     abort(403);
        // }
        $coworking = new Coworking();
        $coworking->name = $request->input('name');
        $coworking->address = $request->input('address');
        $coworking->description = $request->input('description');
        $coworking->metro_station_id = $request->input('metro_station.id');
        $coworking->city_id = $request->input('city_id');
        $coworking->coordinates = $request->input('coordinates');
        // $coworking->phone = $request->input('phone');
        // $coworking->working_hours = $request->input('working_hours');
        $coworking->is_available = true;
        $partner->coworkings()->save($coworking);

        return ['id' => $coworking->id];
    }


    /**
     * Display the specified resource.
     */
    public function show(Coworking $coworking)
    {
        $coworking->files;
        $coworking->load(['properties']);
        $coworking->append(['cover']);
        return Inertia::render('Site/Desktop/Coworking', [
            'coworking' => $coworking,
            'workspacesCount' => $coworking->workspaces()->count()
        ]);
    }

    public function showMobile(Coworking $coworking)
    {
        $coworking->files;
        $coworking->load(['properties']);
        $coworking->append(['cover']);
        return Inertia::render('Site/Mobile/Coworking', [
            'coworking' => $coworking,
            'workspacesCount' => $coworking->workspaces()->count()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Partner $partner, Coworking $coworking)
    {
        // if ($request->user()->cannot('update', $coworking)) {
        //     abort(403);
        // }
        $coworking->metroStation;
        $coworking->append(['cover', 'card']);
        $properties = [];
        $filledIds = [];
        collect($coworking->properties()->with(['fullProperty'])->get())->each(function ($property) use (&$properties, &$filledIds) {
            $properties[] = [
                'name' => $property->fullProperty->name,
                'value' => $property->value,
                'property' => $property->fullProperty
            ];
            $filledIds[] = $property->coworking_property_id;
        });
        collect(CoworkingProperty::whereNotIn('id', $filledIds)->get())->each(function ($property) use (&$properties) {
            $properties[] = [
                'name' => $property->name,
                'value' => null,
                'property' => $property
            ];
        });

        return Inertia::render('Admin/CoworkingEdit', [
            'coworking' => $coworking,
            'partnerId' => $partner->id,
            'cities' => City::all(),
            'metro' => MetroStation::all()->groupBy('city_id'),
            'servProperties' => $properties
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partner $partner, Coworking $coworking)
    {
        if ($request->user()->cannot('update', $coworking)) {
            abort(403);
        }
        $coworking->name = $request->input('name');
        $coworking->address = $request->input('address');
        $coworking->description = $request->input('description');
        $coworking->metro_station_id = $request->input('metro_station.id');
        $coworking->city_id = $request->input('city_id');
        $coworking->coordinates = $request->input('coordinates');
        // $coworking->phone = $request->input('phone');
        // $coworking->working_hours = $request->input('working_hours');
        $coworking->is_available = true;
        $coworking->save();

        foreach ($request->input('properties') as $property) {
            $property = (object)$property;
            $property->property = (object)$property->property;
            if ($property->value != null) {
                CoworkingPropertyValue::updateOrCreate(
                    ['key' => $property->property->key, 'coworking_property_id' => $property->property->id, 'coworking_id' => $coworking->id],
                    ['value' => $property->value]
                );
            }
        }


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function addFile(Request $request, Partner $partner, Coworking $coworking)
    {
        if ($request->user()->cannot('update', $coworking)) {
            abort(403);
        }

        $request->validate([
            'type' => 'required|string',
            'file' => 'required|file'
        ]);

        $path = $request->file('file')->store("partners/$partner->id/coworkings/$coworking->id", 'public');
        $file_db = new File();
        $file_db->user_id = Auth::id();
        $file_db->name = $request->file('file')->getClientOriginalName();
        $file_db->path = $path;
        $file_db->type = Storage::disk('public')->mimeType($path);
        $file_db->size = Storage::disk('public')->size($path);
        $file_db->save();
        $file_db->url;

        $coworking->files()->wherePivot('type', $request->input('type'))->delete();
        $coworking->files()->attach($file_db->id, ['type' => $request->input('type')]);

        return $file_db;
    }
}
