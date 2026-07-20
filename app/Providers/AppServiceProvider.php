<?php

namespace App\Providers;

use App\Models\VisitRequest;
use App\Policies\VisitRequestPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        VisitRequest::class => VisitRequestPolicy::class,
    ];

    public function register(): void {}

    public function boot(): void
    {
        $this->registerPolicies();

        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
