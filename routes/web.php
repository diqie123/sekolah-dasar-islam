<?php

use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\StudentRegistrationController as AdminStudentRegistrationController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TeacherController;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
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

    $siteSetting = $safeValue(fn () => SiteSetting::query()->first());

    $headmaster = $safeValue(function () {
        return Teacher::query()
            ->where('position', 'like', '%Kepala%')
            ->orderByRaw("case when position = 'Kepala Sekolah' then 0 else 1 end")
            ->latest('id')
            ->first();
    });

    $latestGalleryImage = $safeValue(function () {
        return GalleryImage::query()->latest('id')->first();
    });

    if ($siteSetting?->headmaster_teacher_id) {
        $headmaster = $safeValue(fn () => Teacher::query()->find($siteSetting->headmaster_teacher_id));
    }

    return view('site.home', [
        'homeStats' => [
            'teachers' => $safeCount(fn () => Teacher::count()),
            'programs' => $safeCount(fn () => Program::count()),
            'galleries' => $safeCount(fn () => Gallery::count()),
        ],
        'headmaster' => $headmaster,
        'schoolPhoto' => $siteSetting?->school_photo ? null : $latestGalleryImage,
        'schoolPhotoUrl' => $siteSetting?->school_photo ? asset('storage/'.$siteSetting->school_photo) : null,
        'schoolPhotoAlt' => $siteSetting?->school_photo_alt ?: 'Foto Sekolah',
    ]);
})->name('home');

Route::get('/storage/{path}', function (string $path) {
    $path = ltrim($path, '/');

    if ($path === '' || str_contains($path, '..')) {
        abort(404);
    }

    if (! Storage::disk('public')->exists($path)) {
        abort(404);
    }

    $absolutePath = Storage::disk('public')->path($path);
    if (! is_file($absolutePath)) {
        abort(404);
    }

    $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';

    return response()->file($absolutePath, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('path', '.*')->name('storage.public');

if (app()->environment('local')) {
    Route::get('/client', function () {
        return response('// ok', 200)->header('Content-Type', 'application/javascript; charset=UTF-8');
    });

    Route::get('/@vite/client', function () {
        return response('// ok', 200)->header('Content-Type', 'application/javascript; charset=UTF-8');
    });
}

Route::view('/tentang-kami', 'site.profil')->name('profil');

Route::get('/program', [ProgramController::class, 'index'])->name('program');
Route::get('/guru', [TeacherController::class, 'index'])->name('guru');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri');
Route::get('/galeri/{gallery}', [GalleryController::class, 'show'])->name('galeri.show');
Route::get('/berita', [PostController::class, 'index'])->name('berita');
Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('berita.show');

Route::get('/kontak', function () {
    return view('site.kontak');
})->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('registration.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('admin')->middleware('admin.guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('admin.login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('admin.login.store');
});

Route::post('/admin/logout', function (Request $request) {
    Auth::guard('web')->logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('admin.login');
})->middleware('auth')->name('admin.logout');

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    })->name('admin.home');

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/dashboard/site-title', [AdminDashboardController::class, 'upsertSiteTitle'])->name('admin.dashboard.site-title.update');
    Route::delete('/dashboard/site-title', [AdminDashboardController::class, 'clearSiteTitle'])->name('admin.dashboard.site-title.destroy');
    Route::post('/dashboard/site-logo', [AdminDashboardController::class, 'upsertSiteLogo'])->name('admin.dashboard.site-logo.update');
    Route::delete('/dashboard/site-logo', [AdminDashboardController::class, 'clearSiteLogo'])->name('admin.dashboard.site-logo.destroy');

    Route::resource('/posts', AdminPostController::class)->names('admin.posts');
    Route::resource('/galleries', AdminGalleryController::class)->names('admin.galleries');
    Route::delete('/gallery-images/{galleryImage}', [AdminGalleryController::class, 'destroyImage'])->name('admin.gallery-images.destroy');
    Route::resource('/teachers', AdminTeacherController::class)->names('admin.teachers');
    Route::resource('/students', AdminStudentController::class)->names('admin.students');
    Route::resource('/programs', AdminProgramController::class)->names('admin.programs');
    Route::resource('/site-settings', AdminSiteSettingController::class)->names('admin.site-settings');
    Route::resource('/contact-messages', AdminContactMessageController::class)->only(['index', 'show', 'destroy'])->names('admin.contact-messages');
    Route::post('/contact-messages/mark-all-read', [AdminContactMessageController::class, 'markAllRead'])->name('admin.contact-messages.mark-all-read');
    Route::resource('/student-registrations', AdminStudentRegistrationController::class)->only(['index', 'show', 'destroy'])->names('admin.student-registrations');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
