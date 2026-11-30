<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        // user is  currently logged in user, course is the course model that we are trying to manage
        // this gate checks if the user is an admin or if the user is the owner of the course. If either condition is true, the user is allowed to manage the course; otherwise, they are denied access.
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->role === 'admin'
                || $user->id === $course->user_id;
        });
    }
}
