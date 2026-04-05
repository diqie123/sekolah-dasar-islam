<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\StudentRegistration;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        $safeCount = function (callable $fn) {
            try {
                return $fn();
            } catch (Throwable) {
                return 0;
            }
        };

        $safeValue = function (callable $fn, mixed $default = null) {
            try {
                return $fn();
            } catch (Throwable) {
                return $default;
            }
        };

        $months = collect(range(0, 5))
            ->map(fn (int $i) => now()->subMonths(5 - $i)->startOfMonth());

        $start = $months->first()?->copy() ?? now()->startOfMonth();
        $end = now()->endOfMonth();

        $registrationCountsByMonth = $safeValue(function () use ($start, $end) {
            return StudentRegistration::query()
                ->whereBetween('created_at', [$start, $end])
                ->get(['id', 'created_at'])
                ->groupBy(fn (StudentRegistration $r) => Carbon::parse($r->created_at)->format('Y-m'))
                ->map(fn ($group) => $group->count());
        }, collect());

        return view('admin.dashboard', [
            'stats' => [
                'posts' => $safeCount(fn () => Post::where('type', 'berita')->count()),
                'galleries' => $safeCount(fn () => Gallery::count()),
                'teachers' => $safeCount(fn () => Teacher::count()),
                'programs' => $safeCount(fn () => Program::count()),
                'site_settings' => $safeCount(fn () => SiteSetting::count()),
                'registrations_new' => $safeCount(fn () => StudentRegistration::where('status', 'new')->count()),
                'contact_unread' => $safeCount(fn () => ContactMessage::whereNull('read_at')->count()),
            ],
            'recentPosts' => $safeValue(fn () => Post::query()->where('type', 'berita')->latest('id')->take(5)->get(), collect()),
            'recentRegistrations' => $safeValue(fn () => StudentRegistration::query()->latest('id')->take(5)->get(), collect()),
            'recentContactMessages' => $safeValue(fn () => ContactMessage::query()->latest('id')->take(5)->get(), collect()),
            'chartLabels' => $months->map(fn ($m) => $m->format('M Y'))->values(),
            'chartData' => $months
                ->map(fn ($m) => $registrationCountsByMonth->get($m->format('Y-m'), 0))
                ->values(),
        ]);
    }

    public function upsertSiteTitle(Request $request)
    {
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:190'],
        ]);

        try {
            $siteSetting = SiteSetting::query()->first();
            if (! $siteSetting) {
                $siteSetting = SiteSetting::query()->create([]);
            }

            $siteSetting->update([
                'school_name' => $data['school_name'],
            ]);
        } catch (Throwable) {
            return redirect()->route('admin.dashboard')->with('status', 'Gagal memperbarui title website.');
        }

        return redirect()->route('admin.dashboard')->with('status', 'Title website berhasil diperbarui.');
    }

    public function clearSiteTitle()
    {
        try {
            $siteSetting = SiteSetting::query()->first();
            if ($siteSetting) {
                $siteSetting->update([
                    'school_name' => null,
                ]);
            }
        } catch (Throwable) {
            return redirect()->route('admin.dashboard')->with('status', 'Gagal menghapus title website.');
        }

        return redirect()->route('admin.dashboard')->with('status', 'Title website berhasil dihapus.');
    }

    public function upsertSiteLogo(Request $request)
    {
        $data = $request->validate([
            'school_logo' => ['required', 'image', 'max:4096'],
        ]);

        try {
            $siteSetting = SiteSetting::query()->first();
            if (! $siteSetting) {
                $siteSetting = SiteSetting::query()->create([]);
            }

            if ($siteSetting->school_logo) {
                Storage::disk('public')->delete($siteSetting->school_logo);
            }

            $file = $data['school_logo'];
            $uuid = (string) Str::uuid();
            $extension = strtolower($file->extension() ?: 'png');
            $path = "site-settings/school-logo/{$uuid}.{$extension}";

            Storage::disk('public')->putFileAs('site-settings/school-logo', $file, "{$uuid}.{$extension}");

            $siteSetting->update([
                'school_logo' => $path,
            ]);
        } catch (Throwable) {
            return redirect()->route('admin.dashboard')->with('status', 'Gagal memperbarui logo sekolah.');
        }

        return redirect()->route('admin.dashboard')->with('status', 'Logo sekolah berhasil diperbarui.');
    }

    public function clearSiteLogo()
    {
        try {
            $siteSetting = SiteSetting::query()->first();

            if ($siteSetting?->school_logo) {
                Storage::disk('public')->delete($siteSetting->school_logo);
            }

            if ($siteSetting) {
                $siteSetting->update([
                    'school_logo' => null,
                ]);
            }
        } catch (Throwable) {
            return redirect()->route('admin.dashboard')->with('status', 'Gagal menghapus logo sekolah.');
        }

        return redirect()->route('admin.dashboard')->with('status', 'Logo sekolah berhasil dihapus.');
    }
}
