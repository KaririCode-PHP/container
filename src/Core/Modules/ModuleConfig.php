<?php

namespace KaririCode\Container\Core\Modules;

use KaririCode\Container\Exceptions\InvalidConfigException;

final class ModuleConfig
{
    /**
     * Load the configuration from the given file.
     *
     * @param string $configFile
     * @return array
     * @throws InvalidConfigException
     */
    public function load(string $configFile): array
    {
        if (!file_exists($configFile)) {
            throw InvalidConfigException::fileNotFound($configFile);
        }

        $config = require $configFile;

        if (!is_array($config)) {
            throw InvalidConfigException::invalidFormat($configFile);
        }

        return $config;
    }
}
