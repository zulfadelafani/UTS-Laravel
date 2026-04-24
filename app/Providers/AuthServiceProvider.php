<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Chirp;
use App\Policies\ChirpPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Chirp::class => ChirpPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}