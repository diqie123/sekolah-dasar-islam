<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSiteSettingRequest;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use App\Models\Teacher;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class SiteSettingController extends Controller
{
    public function index()
    {
        try {
            $settings = SiteSetting::query()->latest('id')->paginate(10);
        } catch (Throwable) {
            $settings = new LengthAwarePaginator([], 0, 10);
        }

        return view('admin.site-settings.index', compact('settings'));
    }

    public function create()
    {
        try {
            $existing = SiteSetting::query()->first();
            if ($existing) {
                return redirect()->route('admin.site-settings.edit', $existing);
            }
        } catch (Throwable) {
            //
        }

        $teachers = $this->safeTeachers();

        return view('admin.site-settings.create', compact('teachers'));
    }

    public function store(StoreSiteSettingRequest $request)
    {
        try {
            $existing = SiteSetting::query()->first();
            if ($existing) {
                $this->persistSetting($existing, $request);

                return redirect()->route('admin.site-settings.edit', $existing);
            }

            $setting = SiteSetting::create([]);
            $this->persistSetting($setting, $request);

            return redirect()->route('admin.site-settings.edit', $setting);
        } catch (Throwable) {
            return redirect()
                ->route('admin.site-settings.index')
                ->with('status', 'Database belum dimigrasi. Jalankan php artisan migrate.');
        }
    }

    public function show(SiteSetting $siteSetting)
    {
        return view('admin.site-settings.show', ['setting' => $siteSetting]);
    }

    public function edit(SiteSetting $siteSetting)
    {
        $teachers = $this->safeTeachers();

        return view('admin.site-settings.edit', ['setting' => $siteSetting, 'teachers' => $teachers]);
    }

    public function update(UpdateSiteSettingRequest $request, SiteSetting $siteSetting)
    {
        try {
            $this->persistSetting($siteSetting, $request);
        } catch (Throwable) {
            return redirect()
                ->route('admin.site-settings.index')
                ->with('status', 'Database belum dimigrasi. Jalankan php artisan migrate.');
        }

        return redirect()->route('admin.site-settings.edit', $siteSetting);
    }

    public function destroy(SiteSetting $siteSetting)
    {
        try {
            if ($siteSetting->school_photo) {
                Storage::disk('public')->delete($siteSetting->school_photo);
            }

            $siteSetting->delete();
        } catch (Throwable) {
            return redirect()
                ->route('admin.site-settings.index')
                ->with('status', 'Database belum dimigrasi. Jalankan php artisan migrate.');
        }

        return redirect()->route('admin.site-settings.index');
    }

    private function persistSetting(SiteSetting $setting, StoreSiteSettingRequest|UpdateSiteSettingRequest $request): void
    {
        $data = $request->validated();
        unset($data['school_photo']);

        if ($request->hasFile('school_photo')) {
            if ($setting->school_photo) {
                Storage::disk('public')->delete($setting->school_photo);
            }

            $file = $request->file('school_photo');
            $uuid = (string) Str::uuid();
            $extension = strtolower($file->extension() ?: 'jpg');
            $path = "site-settings/school-photo/{$uuid}.{$extension}";

            Storage::disk('public')->putFileAs('site-settings/school-photo', $file, "{$uuid}.{$extension}");

            $data['school_photo'] = $path;
        }

        $setting->update($data);
    }

    private function safeTeachers()
    {
        try {
            return Teacher::query()
                ->orderBy('name')
                ->get(['id', 'name', 'position']);
        } catch (Throwable) {
            return collect();
        }
    }
}
