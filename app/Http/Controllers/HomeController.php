<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
       $categories = Category::whereIn('name', [
            'Interactive Multimedia',
            'Software Engineering'
        ])->with(['courses.writer'])->get();

        return view('home', compact('categories'));
    }
}
