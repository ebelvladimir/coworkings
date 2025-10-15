<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CoworkingController;
use App\Http\Controllers\AdditionalServicesController;
use App\Http\Controllers\TariffController;
use App\Http\Controllers\MainPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContentPageController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkspaceController;
use App\Models\City;
use App\Models\MetroStation;
use App\Models\User;
use App\Models\Workspaces\WorkspaceProperty;
use App\Models\Workspaces\WorkspacePropertyValue;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\RoleUserController;

Route::get('/', function () {
    return Inertia::render('Site/Desktop/Templates', [
        'cities' => City::all(),
        'metro' => MetroStation::all()->groupBy('city_id'),
    ]);
});

Route::get('coworkings', [CoworkingController::class, 'clientQuery'])->name('coworkings.get');
Route::post('/searchCoworking', [CoworkingController::class, 'search'])->name('search_coworking');

Route::get('/coworkings/{coworking}/workspaces', [WorkspaceController::class, 'userIndex'])->name('workspaces.index');
Route::post('/workspaces/{workspace}/booking', [BookingController::class, 'check'])->name('workspace.booking');
Route::get('/workspaces/{workspace}', [WorkspaceController::class, 'userShow'])->name('workspaces.get');
Route::post('/bookings/create', [BookingController::class, 'create'])->name('createBooking');
Route::get('/workspaces/{workspace}/getScheduleForDate', [BookingController::class, 'getScheduleForDate'])->name('getScheduleForDate');
Route::get('/bookings/{booking}/pay', [BookingController::class, 'getPaymentData'])->name('bookings.pay');

Route::get('setBool', function () {
    $val = WorkspaceProperty::where('type', 'boolean')->get();
    foreach ($val as $item) {
        $true_value = json_decode($item->variants)->boolean->true;
        $values = WorkspacePropertyValue::where('property_id', $item->id)->where('value', $true_value)->get();
        foreach ($values as $value) {
            $value->bool_val = 1;
            $value->save();
        }
    }
});

Route::get('/coworkings/{coworking}', [CoworkingController::class, 'show'])->name('coworking.show');

Route::get('/dashboard', [DashboardController::class, 'show'])->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/components', function () {
    return Inertia::render('Site/Desktop/Templates', [
        'cities' => City::all(),
        'metro' => MetroStation::all()->groupBy('city_id'),
    ]);
})->name('components');

Route::get('/pages/{route}', [ContentPageController::class, 'showResource'])->name('resourceShow');
Route::get('/admin/card', [CardController::class, 'show'])->name('lk.admin.card');

Route::get('updateMetroStations', function () {
    return
        $stations = Http::get('https://api.hh.ru/metro');

    foreach ($stations->object() as $city) {
        $newCity = new City();
        $newCity->name = $city->name;
        $newCity->save();

        foreach ($city->lines as $line) {
            foreach ($line->stations as $station) {
                $newStation = new MetroStation();
                $newStation->name = $station->name;
                $newStation->color_hex = $station->line->hex_color;
                $newStation->city_id = $newCity->id;
                $newStation->save();
            }
        }
    }
});
Route::get('/coworkingsTariffs/{partner}/{coworking}/', [TariffController::class, 'index'])->name('coworking.tariffs');
Route::post('/coworkingsTariffs/{partner}/{coworking}/', [TariffController::class, 'all'])->name('coworking.allTariffs');
Route::get('/coworkingsServices/{partner}/{coworking}/', [AdditionalServicesController::class, 'index'])->name('coworking.services');
Route::post('/coworkingsServices/{partner}/{coworking}/', [AdditionalServicesController::class, 'all'])->name('coworking.allServices');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('phpmyinfo', function () {
    phpinfo(); 
})->name('phpmyinfo');

/** Мобильная версия */

Route::prefix('m')->name('m.')->group(function () {
    Route::get('/', [MainPageController::class, 'mobile']);
    Route::get('/components', function () {
        return Inertia::render('Site/Mobile/Templates', [
            'cities' => City::all(),
            'metro' => MetroStation::all()->groupBy('city_id'),
        ]);
    })->name('components');
    Route::get('/pages/{route}', [ContentPageController::class, 'showResourceMobile'])->name('resourceShow');
    Route::get('/coworkings/{coworking}', [CoworkingController::class, 'showMobile'])->name('coworking.showMobile');
});


require __DIR__ . '/auth.php';