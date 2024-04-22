<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

interface Provider
{
    /**
     * Register any application services.
     *
     * @param Container $container
     * @return void
     */
    public function register(Container $container): void;

    /**
     * Boot any application services.
     *
     * @param Container $container
     * @return void
     */
    public function boot(Container $container): void;
}
