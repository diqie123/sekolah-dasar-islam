<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::query()
            ->with(['images' => function ($q) {
                $q->orderBy('sort_order')->orderBy('id');
            }])
            ->latest('id')
            ->get();

        return view('site.galeri', compact('galleries'));
    }

    public function show(Gallery $gallery)
    {
        $gallery->load(['images' => function ($q) {
            $q->orderBy('sort_order')->orderBy('id');
        }]);

        return view('site.galeri-show', compact('gallery'));
    }
}
