<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $programs = Program::query()
            ->latest('id')
            ->paginate(10);

        return view('admin.programs.index', compact('programs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.programs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProgramRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('icon_path')) {
            $file = $request->file('icon_path');
            $uuid = (string) Str::uuid();

            try {
                $path = "programs/{$uuid}.jpg";
                $image = Image::read($file->getPathname())->coverDown(256, 256);
                Storage::disk('public')->put($path, (string) $image->toJpeg(85));
            } catch (\Throwable) {
                $extension = strtolower($file->extension() ?: 'jpg');
                $path = "programs/{$uuid}.{$extension}";
                Storage::disk('public')->putFileAs('programs', $file, "{$uuid}.{$extension}");
            }

            $data['icon_path'] = $path;
        }

        $program = Program::create($data);

        return redirect()->route('admin.programs.edit', $program);
    }

    /**
     * Display the specified resource.
     */
    public function show(Program $program)
    {
        return view('admin.programs.show', compact('program'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Program $program)
    {
        return view('admin.programs.edit', compact('program'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProgramRequest $request, Program $program)
    {
        $data = $request->validated();

        if ($request->hasFile('icon_path')) {
            if ($program->icon_path) {
                Storage::disk('public')->delete($program->icon_path);
            }

            $file = $request->file('icon_path');
            $uuid = (string) Str::uuid();

            try {
                $path = "programs/{$uuid}.jpg";
                $image = Image::read($file->getPathname())->coverDown(256, 256);
                Storage::disk('public')->put($path, (string) $image->toJpeg(85));
            } catch (\Throwable) {
                $extension = strtolower($file->extension() ?: 'jpg');
                $path = "programs/{$uuid}.{$extension}";
                Storage::disk('public')->putFileAs('programs', $file, "{$uuid}.{$extension}");
            }

            $data['icon_path'] = $path;
        }

        $program->update($data);

        return redirect()->route('admin.programs.edit', $program);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Program $program)
    {
        if ($program->icon_path) {
            Storage::disk('public')->delete($program->icon_path);
        }

        $program->delete();

        return redirect()->route('admin.programs.index');
    }
}
