<?php

namespace App\Providers;

use App\Models\Kpi;
use App\Models\Penilaian;
use App\Models\PeriodePenilaian;
use App\Models\Sekolah;
use App\Models\User;
use App\Models\Yayasan;
use App\Policies\KpiPolicy;
use App\Policies\PenilaianPolicy;
use App\Policies\PeriodePolicy;
use App\Policies\SekolahPolicy;
use App\Policies\UserPolicy;
use App\Policies\YayasanPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Yayasan::class => YayasanPolicy::class,
        Sekolah::class => SekolahPolicy::class,
        User::class => UserPolicy::class,
        Kpi::class => KpiPolicy::class,
        PeriodePenilaian::class => PeriodePolicy::class,
        Penilaian::class => PenilaianPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define Gates for simple authorization
        Gate::define('manage-yayasan', function (User $user) {
            return $user->role === 'super_admin';
        });

        Gate::define('manage-sekolah', function (User $user) {
            return $user->role === 'super_admin';
        });

        Gate::define('manage-all-users', function (User $user) {
            return $user->role === 'super_admin';
        });

        Gate::define('view-peer-review-details', function (User $user) {
            return in_array($user->role, ['admin_sekolah', 'atasan']);
        });
    }
}
