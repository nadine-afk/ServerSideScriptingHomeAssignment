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

    //check the contact form
    public function sendContact(Request $request){
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'regex:/^[0-9+ ]{8,15}$/'],
            'message' => 'required|string|min:10|max:1000',
        ], [
            'phone.regex' => 'Enter a phone number with 8 to 15 digits.',
        ]);
        
        return redirect()->route('contact')->with('success', 'Thank you! Your message has been sent.');
    }
}
