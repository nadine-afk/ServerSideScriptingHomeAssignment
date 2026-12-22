<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Motorcycle;

class PageController extends Controller
{
    //Home Page
    public function home()
    {
        return view('home', [
            //each category with its bikes and how many it has
            'categories' => Category::with('motorcycles')->withCount('motorcycles')->get(),
            //each bike  with its category
            'motorcycles' => Motorcycle::with('category')->orderBy('name')->get(),
        ]);
    }

    //Gallery Page
    public function gallery()
    {
        return view('gallery', [
            'motorcycles' => Motorcycle::with('category')->get(),
        ]);
    }

    //Contact Page
    public function contact()
    {
        return view('contact');
    }
}
