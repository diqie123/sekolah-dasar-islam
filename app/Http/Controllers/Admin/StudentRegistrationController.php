<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentRegistration;

class StudentRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentRegistrations = StudentRegistration::query()
            ->latest('id')
            ->paginate(15);

        return view('admin.student-registrations.index', compact('studentRegistrations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    /**
     * Display the specified resource.
     */
    public function show(StudentRegistration $studentRegistration)
    {
        return view('admin.student-registrations.show', compact('studentRegistration'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentRegistration $studentRegistration)
    {
        $studentRegistration->delete();

        return redirect()->route('admin.student-registrations.index');
    }
}
