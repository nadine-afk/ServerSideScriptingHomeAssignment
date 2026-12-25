<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MotorcycleController extends Controller
{
    //the sort options people can choose from the list
    private $sorts = [
        'oldest' => ['id', 'asc'],
        'name' => ['name', 'asc'],
        'price_low' => ['price', 'asc'],
        'price_high' => ['price', 'desc'],
    ];

    //shows all the motorcycles, with a category filter and sorting
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        //only allow the sort options in the list above
        $sort = $request->query('sort', 'oldest');
        if (! isset($this->sorts[$sort])) {
            $sort = 'oldest';
        }

        $motorcycles = Motorcycle::with('category')
            //?category=sportbike shows only the bikes in that category
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', function ($query) use ($request) {
                    $query->where('url_name', $request->query('category'));
                });
            })
            ->orderBy($this->sorts[$sort][0], $this->sorts[$sort][1])
            ->get();

        return view('motorcycles.index', compact('motorcycles', 'categories', 'sort'));
    }

    //shows the form to add a motorcycle
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('motorcycles.create', compact('categories'));
    }

    //checks and saves a new motorcycle
    public function store(Request $request)
    {
        $data = $this->validateMotorcycle($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request);
        }

        Motorcycle::create($data);

        return redirect()->route('motorcycles.index')->with('success', 'Motorcycle added.');
    }

    //shows the form to edit a motorcycle
    public function edit(Motorcycle $motorcycle)
    {
        $categories = Category::orderBy('name')->get();

        return view('motorcycles.edit', compact('motorcycle', 'categories'));
    }

    //checks and saves the changes
    public function update(Request $request, Motorcycle $motorcycle)
    {
        $data = $this->validateMotorcycle($request, $motorcycle);

        //only change the picture if a new one was chosen
        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request);
        } else {
            unset($data['image']);
        }

        $motorcycle->update($data);

        return redirect()->route('motorcycles.index')->with('success', 'Motorcycle updated.');
    }

    //deletes a motorcycle, but only if it has no orders
    public function destroy(Motorcycle $motorcycle)
    {
        if ($motorcycle->orders()->count() > 0) {
            return redirect()->route('motorcycles.index')->with('error', 'You cannot delete a motorcycle that has orders.');
        }

        $motorcycle->delete();

        return redirect()->route('motorcycles.index')->with('success', 'Motorcycle deleted.');
    }

    //the same checks for adding and editing
    private function validateMotorcycle(Request $request, $motorcycle = null)
    {
        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            //each bike needs its own name, because its URL is made from it
            'name' => ['required', 'string', 'max:100', Rule::unique('motorcycles', 'name')->ignore($motorcycle)],
            'price' => 'required|numeric|min:1|max:1000000',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    //moves the picture into public/images and returns its new file name
    private function saveImage(Request $request)
    {
        $file = $request->file('image');
        $name = time() . '_' . $file->hashName();
        $file->move(public_path('images'), $name);

        return $name;
    }
}