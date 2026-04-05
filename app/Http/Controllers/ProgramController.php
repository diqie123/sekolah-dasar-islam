<?php

namespace App\Http\Controllers;

use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::query()
            ->latest('id')
            ->get();

        return view('site.program', compact('programs'));
    }
}
