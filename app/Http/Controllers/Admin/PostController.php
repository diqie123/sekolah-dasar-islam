<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $type = request('type');
        $allowedTypes = ['berita', 'pengumuman', 'kegiatan', 'prestasi', 'fasilitas', 'alumni', 'dokumen', 'video', 'slider', 'jadwal'];
        $type = in_array($type, $allowedTypes, true) ? $type : null;

        $posts = Post::query()
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderByDesc('sort_order')
            ->latest('id')
            ->paginate(10);

        return view('admin.posts.index', compact('posts', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $type = request('type');

        return view('admin.posts.create', compact('type'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        unset($data['attachment']);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);

        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $uuid = (string) Str::uuid();

            try {
                $path = "posts/{$uuid}.jpg";
                $image = Image::read($file->getPathname())
                    ->coverDown(1200, 630);
                Storage::disk('public')->put($path, (string) $image->toJpeg(85));
            } catch (\Throwable) {
                $extension = strtolower($file->extension() ?: 'jpg');
                $path = "posts/{$uuid}.{$extension}";
                Storage::disk('public')->putFileAs('posts', $file, "{$uuid}.{$extension}");
            }

            $data['featured_image'] = $path;
        }

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $uuid = (string) Str::uuid();
            $extension = strtolower($file->extension() ?: 'bin');
            $path = "posts/attachments/{$uuid}.{$extension}";

            Storage::disk('public')->putFileAs('posts/attachments', $file, "{$uuid}.{$extension}");

            $data['attachment_path'] = $path;
        }

        $post = Post::create($data);

        return redirect()->route('admin.posts.edit', $post);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $data = $request->validated();
        unset($data['attachment']);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }

            $file = $request->file('featured_image');
            $uuid = (string) Str::uuid();

            try {
                $path = "posts/{$uuid}.jpg";
                $image = Image::read($file->getPathname())
                    ->coverDown(1200, 630);
                Storage::disk('public')->put($path, (string) $image->toJpeg(85));
            } catch (\Throwable) {
                $extension = strtolower($file->extension() ?: 'jpg');
                $path = "posts/{$uuid}.{$extension}";
                Storage::disk('public')->putFileAs('posts', $file, "{$uuid}.{$extension}");
            }

            $data['featured_image'] = $path;
        }

        if ($request->hasFile('attachment')) {
            if ($post->attachment_path) {
                Storage::disk('public')->delete($post->attachment_path);
            }

            $file = $request->file('attachment');
            $uuid = (string) Str::uuid();
            $extension = strtolower($file->extension() ?: 'bin');
            $path = "posts/attachments/{$uuid}.{$extension}";

            Storage::disk('public')->putFileAs('posts/attachments', $file, "{$uuid}.{$extension}");

            $data['attachment_path'] = $path;
        }

        $post->update($data);

        return redirect()->route('admin.posts.edit', $post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        if ($post->attachment_path) {
            Storage::disk('public')->delete($post->attachment_path);
        }

        $post->delete();

        return redirect()->route('admin.posts.index');
    }
}
