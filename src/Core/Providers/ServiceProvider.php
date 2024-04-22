<?php

namespace KaririCode\Container\Providers;

use KaririCode\Container\Contracts\Container;
use KaririCode\Container\Contracts\Provider;

abstract class ServiceProvider implements Provider
{
    /**
     * The container instance.
     *
     * @var Container
     */
    protected Container $container;

    /**
     * Register any application services.
     *
     * @param Container $container
     * @return void
     */
    public function register(Container $container): void
    {
        $this->container = $container;
    }

    /**
     * Boot any application services.
     *
     * @param Container $container
     * @return void
     */
    public function boot(Container $container): void
    {
        //
    }
}
