<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function show($id)
    {
        $course = \App\Models\Course::with(['category', 'writer'])->findOrFail($id);
        return view('course.show', compact('course'));
    }
}
