<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::query()
            ->latest('id')
            ->get();

        return view('site.guru', compact('teachers'));
    }
}
