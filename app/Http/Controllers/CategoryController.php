<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
        $courses = $category->courses()->with('writer')->paginate(6);
        return view('category.show', compact('category', 'courses'));
    }
}
