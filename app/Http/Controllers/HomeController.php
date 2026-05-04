<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Design;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index(Request $request)
{
    $categories = Category::all();
    
    $selectedCategory = null;
    if ($request->has('category')) {
        $selectedCategory = Category::find($request->category);
    }

    $query = Design::query();

    if ($request->has('category')) {
        $query->where('category_id', $request->category);
    }

    if ($request->has('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $designs = $query->latest()->get();

    return view('welcome', compact('categories', 'designs', 'selectedCategory'));
}
}