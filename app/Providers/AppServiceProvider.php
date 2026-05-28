<?php

// namespace App\Providers;

// use App\Models\Permit;
// use App\Models\User;
// use App\Policies\PermitPolicy;
// use Illuminate\Auth\Access\Response;
// use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
// use Illuminate\Support\Facades\Gate;

// class AuthServiceProvider extends ServiceProvider
// {
//     /**
//      * The policy mappings for the application.
//      *
//      * @var array<class-string, class-string>
//      */
//     protected $policies = [
//         Permit::class => PermitPolicy::class,
//     ];

//     /**
//      * Register any authentication / authorization services.
//      */
//     public function boot(): void
//     {
//         $this->registerPolicies();

//         // Optional: Define gates untuk role-based access
//         Gate::define('access-peserta-dashboard', function (User $user) {
//             return $user->role === 'peserta';
//         });

//         Gate::define('access-mentor-dashboard', function (User $user) {
//             return $user->role === 'mentor';
//         });

//         Gate::define('access-hcs-dashboard', function (User $user) {
//             return $user->role === 'hcs';
//         });

//         Gate::define('access-satpam-dashboard', function (User $user) {
//             return $user->role === 'satpam';
//         });
//     }
// }

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
    }
}