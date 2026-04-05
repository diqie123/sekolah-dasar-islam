<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::query()
            ->latest('id')
            ->paginate(10);

        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeacherRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $uuid = (string) Str::uuid();

            try {
                $path = "teachers/{$uuid}.jpg";
                $image = Image::read($file->getPathname())->coverDown(800, 800);
                Storage::disk('public')->put($path, (string) $image->toJpeg(85));
            } catch (\Throwable) {
                $extension = strtolower($file->extension() ?: 'jpg');
                $path = "teachers/{$uuid}.{$extension}";
                Storage::disk('public')->putFileAs('teachers', $file, "{$uuid}.{$extension}");
            }

            $data['photo'] = $path;
        }

        $teacher = Teacher::create($data);

        return redirect()->route('admin.teachers.edit', $teacher);
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($teacher->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }

            $file = $request->file('photo');
            $uuid = (string) Str::uuid();

            try {
                $path = "teachers/{$uuid}.jpg";
                $image = Image::read($file->getPathname())->coverDown(800, 800);
                Storage::disk('public')->put($path, (string) $image->toJpeg(85));
            } catch (\Throwable) {
                $extension = strtolower($file->extension() ?: 'jpg');
                $path = "teachers/{$uuid}.{$extension}";
                Storage::disk('public')->putFileAs('teachers', $file, "{$uuid}.{$extension}");
            }

            $data['photo'] = $path;
        }

        $teacher->update($data);

        return redirect()->route('admin.teachers.edit', $teacher);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }

        $teacher->delete();

        return redirect()->route('admin.teachers.index');
    }
}
