<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class CardController extends Controller
{
    public function show()
    {
        return Inertia::render('Admin/Card');
    }
}
