<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Garden;
use App\Models\Maintenance;
use App\Policies\BookingPolicy;
use App\Policies\GardenPolicy;
use App\Policies\MaintenancePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Garden::class => GardenPolicy::class,
        Booking::class => BookingPolicy::class,
        Maintenance::class => MaintenancePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
