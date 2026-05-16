<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ServiceLayerProvider extends ServiceProvider
{
    public array $singletons = [
        \App\Services\Contracts\PaymentGatewayInterface::class => \App\Services\Payment\MidtransGateway::class,
        \App\Services\Contracts\NotificationDispatcherInterface::class => \App\Services\Notification\NotificationDispatcher::class,
    ];

    public function register(): void
    {
        //
    }
}
