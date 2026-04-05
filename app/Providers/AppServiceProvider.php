<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $siteSettings = null;

        try {
            $siteSettings = SiteSetting::query()->first();
        } catch (Throwable) {
            $siteSettings = null;
        }

        View::share('siteSettings', $siteSettings);

        if (app()->environment('local')) {
            try {
                $admin = User::withTrashed()->where('email', 'admin@example.com')->first();

                if (! $admin) {
                    User::query()->create([
                        'name' => 'Admin SDI',
                        'email' => 'admin@example.com',
                        'email_verified_at' => now(),
                        'password' => 'password',
                        'role' => 'admin',
                        'is_admin' => true,
                        'remember_token' => Str::random(10),
                    ]);
                } else {
                    if ($admin->trashed()) {
                        $admin->restore();
                    }

                    $admin->forceFill([
                        'role' => 'admin',
                        'is_admin' => true,
                    ]);

                    $admin->save();
                }
            } catch (Throwable) {
            }
        }
    }
}
