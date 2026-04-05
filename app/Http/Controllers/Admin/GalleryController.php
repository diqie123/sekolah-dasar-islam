<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGalleryRequest;
use App\Http\Requests\UpdateGalleryRequest;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::query()
            ->withCount('images')
            ->latest('id')
            ->paginate(10);

        return view('admin.galleries.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.galleries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGalleryRequest $request)
    {
        $data = $request->validated();

        $gallery = Gallery::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'] ?? null,
        ]);

        $this->storeGalleryImages($gallery, $request->file('images', []));

        return redirect()->route('admin.galleries.edit', $gallery);
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        $gallery->load(['images' => function ($q) {
            $q->orderBy('sort_order')->orderBy('id');
        }]);

        return view('admin.galleries.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        $gallery->load(['images' => function ($q) {
            $q->orderBy('sort_order')->orderBy('id');
        }]);

        return view('admin.galleries.edit', compact('gallery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGalleryRequest $request, Gallery $gallery)
    {
        $data = $request->validated();

        $gallery->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'] ?? null,
        ]);

        if ($request->hasFile('images')) {
            $this->storeGalleryImages($gallery, $request->file('images', []));
        }

        return redirect()->route('admin.galleries.edit', $gallery);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        $gallery->load('images');

        foreach ($gallery->images as $img) {
            $this->deleteGalleryImageFiles($img);
            $img->delete();
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index');
    }

    public function destroyImage(GalleryImage $galleryImage)
    {
        $gallery = $galleryImage->gallery;

        $this->deleteGalleryImageFiles($galleryImage);
        $galleryImage->delete();

        return redirect()->route('admin.galleries.edit', $gallery);
    }

    private function storeGalleryImages(Gallery $gallery, array $files): void
    {
        $nextSort = (int) ($gallery->images()->max('sort_order') ?? 0);

        foreach ($files as $file) {
            $nextSort++;

            $imagePath = $file->store('galleries/images', 'public');

            $thumbPath = null;
            try {
                $thumbImage = Image::read($file->getPathname())->coverDown(900, 600);
                $thumbPath = 'galleries/thumbs/'.Str::uuid().'.jpg';
                Storage::disk('public')->put($thumbPath, (string) $thumbImage->toJpeg(80));
            } catch (\Throwable $e) {
                $thumbPath = null;
            }

            $gallery->images()->create([
                'image_path' => $imagePath,
                'thumbnail_path' => $thumbPath,
                'alt' => $gallery->title,
                'sort_order' => $nextSort,
            ]);
        }
    }

    private function deleteGalleryImageFiles(GalleryImage $img): void
    {
        if ($img->image_path) {
            Storage::disk('public')->delete($img->image_path);
        }

        if ($img->thumbnail_path) {
            Storage::disk('public')->delete($img->thumbnail_path);
        }
    }
}
