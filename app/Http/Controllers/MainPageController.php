<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MainPageController extends Controller
{
    public function show()
    {

    }

    public function mobile()
    {
        return Inertia::render('Site/Mobile/MainPage',[
            'stories'=>Story::all()->append(['story'])
        ]);
    }
}
