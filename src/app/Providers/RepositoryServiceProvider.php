<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Map of repository contracts to concrete implementations.
     */
    public array $bindings = [
        \App\Repositories\Contracts\UserRepositoryInterface::class         => \App\Repositories\UserRepository::class,
        \App\Repositories\Contracts\EventRepositoryInterface::class        => \App\Repositories\EventRepository::class,
        \App\Repositories\Contracts\ContestantRepositoryInterface::class   => \App\Repositories\ContestantRepository::class,
        \App\Repositories\Contracts\RegistrationRepositoryInterface::class => \App\Repositories\RegistrationRepository::class,
        \App\Repositories\Contracts\JudgeRepositoryInterface::class        => \App\Repositories\JudgeRepository::class,
        \App\Repositories\Contracts\ScoreRepositoryInterface::class        => \App\Repositories\ScoreRepository::class,
        \App\Repositories\Contracts\PaymentRepositoryInterface::class      => \App\Repositories\PaymentRepository::class,
        \App\Repositories\Contracts\LeagueRepositoryInterface::class       => \App\Repositories\LeagueRepository::class,
    ];

    public function register(): void
    {
        foreach ($this->bindings as $abstract => $concrete) {
            $this->app->bind($abstract, $concrete);
        }
    }
}
