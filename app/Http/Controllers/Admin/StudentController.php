<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::query()
            ->latest('id')
            ->paginate(10);

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();

        if (! array_key_exists('is_active', $data)) {
            $data['is_active'] = true;
        }

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $uuid = (string) Str::uuid();

            try {
                $path = "students/{$uuid}.jpg";
                $image = Image::read($file->getPathname())->coverDown(800, 800);
                Storage::disk('public')->put($path, (string) $image->toJpeg(85));
            } catch (\Throwable) {
                $extension = strtolower($file->extension() ?: 'jpg');
                $path = "students/{$uuid}.{$extension}";
                Storage::disk('public')->putFileAs('students', $file, "{$uuid}.{$extension}");
            }

            $data['photo'] = $path;
        }

        $student = Student::create($data);

        return redirect()->route('admin.students.edit', $student);
    }

    public function show(Student $student)
    {
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $data = $request->validated();

        if (! array_key_exists('is_active', $data)) {
            $data['is_active'] = false;
        }

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }

            $file = $request->file('photo');
            $uuid = (string) Str::uuid();

            try {
                $path = "students/{$uuid}.jpg";
                $image = Image::read($file->getPathname())->coverDown(800, 800);
                Storage::disk('public')->put($path, (string) $image->toJpeg(85));
            } catch (\Throwable) {
                $extension = strtolower($file->extension() ?: 'jpg');
                $path = "students/{$uuid}.{$extension}";
                Storage::disk('public')->putFileAs('students', $file, "{$uuid}.{$extension}");
            }

            $data['photo'] = $path;
        }

        $student->update($data);

        return redirect()->route('admin.students.edit', $student);
    }

    public function destroy(Student $student)
    {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return redirect()->route('admin.students.index');
    }
}
