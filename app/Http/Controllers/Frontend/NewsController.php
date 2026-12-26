<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;

class NewsController extends Controller
{
    public function index()
    {
        $articles = Page::where('parent', 'news')
            ->where('is_active', 1)
            ->latest()
            ->paginate(9);

        return view('frontend.news', compact('articles'));
    }

    public function careers()
    {
        return view('frontend.careers');
    }
}
