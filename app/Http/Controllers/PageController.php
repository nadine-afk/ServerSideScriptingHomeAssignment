<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //Home Page
    public function home()
    {
        return view('home', [
            'categories' => $this->categories(),
            'motorcycles' => $this->motorcycles(),
        ]);
    }

    //Gallery Page
    public function gallery()
    {
        return view('gallery', [
            'motorcycles' => $this->motorcycles(),
        ]);
    }

    //Contact Page
    public function contact()
    {
        return view('contact');
    }

    private function categories()
    {
        return [
            ['name' => 'SportBike', 'image' => 'Sportbike.jpg', 'motorcycles_count' => 1],
            ['name' => 'Motocross', 'image' => 'Motocross.jpg', 'motorcycles_count' => 1],
            ['name' => 'Enduro', 'image' => 'Enduro.jpg', 'motorcycles_count' => 1],
            ['name' => 'Touring', 'image' => 'Touring.jpg', 'motorcycles_count' => 1],
            ['name' => 'Scooter', 'image' => 'Scooter.jpg', 'motorcycles_count' => 1]
        ];
    }

    private function motorcycles()
    {
        return [
            ['id' => 1, 'name' => 'Honda CBR1000RR Fireblade', 'category' => ['name' => 'SportBike'], 'price' => 18500, 'image' => 'Sportbike.jpg'],
            ['id' => 2, 'name' => 'Dirt Bike', 'category' => ['name' => 'Motocross'], 'price' => 10900, 'image' => 'Motocross.jpg'],
            ['id' => 3, 'name' => 'KTM 390 Enduro R', 'category' => ['name' => 'Enduro'], 'price' => 11200, 'image' => 'Enduro.jpg'],
            ['id' => 4, 'name' => 'Honda Gold Wing Tour', 'category' => ['name' => 'Touring'], 'price' => 22900, 'image' => 'Touring.jpg'],
            ['id' => 5, 'name' => 'Honda PCX', 'category' => ['name' => 'Scooter'], 'price' => 4800, 'image' => 'Scooter.jpg'],
        ];
    }
}
