<?php
namespace App\Providers;
use App\Models\OrdenSoporte;
use App\Models\User;
use App\Policies\OrdenSoportePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}
    public function boot(): void
    {
        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin());
        Gate::policy(OrdenSoporte::class, OrdenSoportePolicy::class);
    }
}
