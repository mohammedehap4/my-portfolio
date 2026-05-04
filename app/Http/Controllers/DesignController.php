<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DesignController extends Controller
{
    /**
     */
public function index(Request $request)
{
    $designs = \App\Models\Design::with('category')->latest()->get();
    
    return view('admin.designs.index', compact('designs'));
}

   

    /**
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.designs.create', compact('categories'));
    }

    /**
]     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('designs_images', 'public');
        }

        Design::create([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'image'       => $imagePath,
            'description' => $request->description,
        ]);

        return redirect()->route('designs.index')->with('success', 'تم رفع التصميم بنجاح!');
    }

    /**
     */ 
     
    public function edit($id)
{
    $design = \App\Models\Design::findOrFail($id);
    $categories = \App\Models\Category::all();
    return view('admin.designs.edit', compact('design', 'categories'));
}
    public function update(Request $request, Design $design)
    {
        $request->validate([
        'category_id' => 'required|exists:categories,id',
        'title'       => 'required|string|max:255',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    $data = [
        'category_id' => $request->category_id,
        'title'       => $request->title,
    ];

    if ($request->hasFile('image')) {
        if (Storage::disk('public')->exists($design->image)) {
            Storage::disk('public')->delete($design->image);
        }
        $data['image'] = $request->file('image')->store('designs_images', 'public');
    }

    $design->update($data);

    return redirect()->route('designs.index')->with('success', 'تم تحديث التصميم بنجاح'); 
    }

    /**
     */
    public function destroy(Design $design)
    {
        if (Storage::disk('public')->exists($design->image)) {
            Storage::disk('public')->delete($design->image);
        }

        $design->delete();

        return redirect()->back()->with('success', 'تم حذف التصميم بنجاح');
    } 
      

 public function welcome(Request $request)
{
    $categories = \App\Models\Category::all();
    $query = \App\Models\Design::query();

    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    $designs = $query->latest()->get();

    return view('welcome', compact('categories', 'designs'));
}
public function send(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]);


    return back()->with('success', 'تم إرسال رسالتك بنجاح!');
}
}