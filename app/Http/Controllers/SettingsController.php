<?php

namespace App\Http\Controllers;

use App\Models\Coworkings\CoworkingProperty;
use App\Models\Workspaces\WorkspaceProperty;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function show()
    {
        return Inertia::render('Admin/Settings', [
            'properties' => CoworkingProperty::all(),
            'propertiesWorkspace' => WorkspaceProperty::all(),
        ]);
    }
}
