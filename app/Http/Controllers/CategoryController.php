<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    //shows all the categories
    public function index()
    {
        $categories = Category::withCount('motorcycles')->get();
        return view('categories.index', compact('categories'));
    }
    
    //shows the form to add a category
    public function create()
    {
        return view('categories.create');
    }

    //checks and saves a new category
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50|unique:categories,name',
        ]);

        Category::create($data);

        return redirect()->route('categories.index')->with('success', 'Category added.');
    }

    //shows the form to edit a category
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    //checks and saves the changes
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50|unique:categories,name,' . $category->id,
        ]);

        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }

    //deletes a category 
    public function destroy(Category $category)
    {
        if ($category->motorcycles()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Cannot delete category that still have motorcycles.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}
