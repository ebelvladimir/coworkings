<?php

namespace App\Http\Controllers;

use App\Models\ContentPage;
use App\Models\ContentPageCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContentPageController extends Controller
{
    public function showResource($route)
    {

        $article = ContentPage::where('route', $route)->first();
//        dd($article);
       $article->category_name = ContentPageCategory::find($article->content_page_category_id)->name;
        return Inertia::render('Site/Desktop/Article', [
            'article' => $article,
           // 'categories' => ContentPageCategory::all(),
        ])
            ->title($article->title)
            ->description($article->description)
            ->tag('<meta name="keywords" content="' . $article->keywords . '" />');
    }
    public function showResourceMobile($route)
    {

        $article = ContentPage::where('route', $route)->first();
//        dd($article);
        $article->category_name = ContentPageCategory::find($article->content_page_category_id)->name;
        return Inertia::render('Site/Mobile/Article', [
            'article' => $article,
            // 'categories' => ContentPageCategory::all(),
        ]);
        //  ->title($article->title)
        //  ->description($article->description)
        //  ->tag('<meta name="keywords" content="' . $article->keywords . '" />');
    }
}
