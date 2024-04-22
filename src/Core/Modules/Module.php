<?php

namespace KaririCode\Container\Code\Modules;

use KaririCode\Container\Contracts\Container;
use KaririCode\Container\Contracts\ServiceProvider;

class Module
{
    /**
     * Register the module's service providers.
     *
     * @param Container $container
     * @param array $providers
     * @return void
     */
    public function registerProviders(Container $container, array $providers): void
    {
        foreach ($providers as $provider) {
            $this->registerProvider($container, $provider);
        }
    }

    /**
     * Register a service provider with the container.
     *
     * @param Container $container
     * @param string|ServiceProvider $provider
     * @return void
     */
    protected function registerProvider(Container $container, string|ServiceProvider $provider): void
    {
        if (is_string($provider)) {
            $provider = $container->make($provider);
        }

        if ($provider instanceof ServiceProvider) {
            $provider->register($container);
        }
    }

    /**
     * Load the module's configuration.
     *
     * @param Container $container
     * @param string $configFile
     * @return void
     */
    public function registerConfig(Container $container, string $configFile): void
    {
        $config = (new ModuleConfig())->load($configFile);

        foreach ($config as $key => $value) {
            $container->instance($key, $value);
        }
    }
}
