<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     */
    public function index(Request $request)
{
    $categories = Category::all();
    $query = Design::query();

    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $designs = $query->latest()->get();

    return view('categories', compact('categories', 'designs')); 
}

    /**
     */
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    \App\Models\Category::create([
        'name_ar' => $request->name, 
        'name'    => $request->name,      
    ]);

    return back()->with('success', 'تم إضافة القسم بنجاح!');
}

    /**
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'تم حذف القسم بنجاح');
    }
}