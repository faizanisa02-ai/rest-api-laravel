<?php

namespace App\Providers;

use App\Events\PostCreated;
use App\Listeners\LogPostCreated;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PostCreated::class => [
            LogPostCreated::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}