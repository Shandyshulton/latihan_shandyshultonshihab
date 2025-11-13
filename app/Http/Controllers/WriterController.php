<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Writer;

class WriterController extends Controller
{
    public function index()
    {
        $writers = \App\Models\Writer::all();
        return view('writers.index', compact('writers'));
    }

    public function show($id)   
    {
        $writer = Writer::findOrFail($id);
        $courses = $writer->courses()->with('category')->paginate(6);
        return view('writers.show', compact('writer','courses'));
    }
}
