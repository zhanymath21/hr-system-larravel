<?php

namespace App\Providers;

use App\Models\EmploymentStatus;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Employee;
use App\Policies\EmployeePolicy;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Blade::if('can_perm', fn(string $perm) => auth()->check() && auth()->user()->hasPermission($perm));
        Blade::if('has_role', fn(...$slugs) => auth()->check() && auth()->user()->hasRole(...$slugs));

        View::composer('layouts.partials.sidebar', function ($view) {
            $view->with('sidebarStatuses', EmploymentStatus::all());
        });

        Gate::policy(Employee::class, EmployeePolicy::class);
    }
}
