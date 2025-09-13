<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    function index()
    {
        $categories = Category::orderBy('status', 'desc')->latest()->get();

        return view('backend.category.index',compact('categories'));
    }

    function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:categories,title',
            'icon' => 'nullable|mimes:jpg,webp,png',
        ]);

        if ($request->hasFile('icon')) {
            $fileName = str($request->title)->slug() . '-' . uniqid() . '.' . $request->icon->extension();
            $path = $request->icon->storeAs('categories', $fileName, 'public');
        }
       Category::create([
            'title' => $request->title,
            'slug' => str($request->title)->slug(),
            'icon' => $path ?? null,
        ]);
        return back()->with('msg', [
            'type' => 'success',
            'res'  => 'category added successfully'
        ]);
    }
    function statusUpdate($id){
        $category = Category::find($id);
        $category->status = !$category->status;
        $category->save();
        return back();
    }
}
