<?php

namespace KaririCode\Container\Exceptions;

use Exception;

final class InvalidConfigException extends Exception
{
    /**
     * Create a new exception instance when a config file is not found.
     *
     * @param string $configFile
     * @return static
     */
    public static function fileNotFound(string $configFile): self
    {
        return new static("Config file [{$configFile}] not found.");
    }

    /**
     * Create a new exception instance when a config file has an invalid format.
     *
     * @param string $configFile
     * @return static
     */
    public static function invalidFormat(string $configFile): self
    {
        return new static("Config file [{$configFile}] has an invalid format.");
    }
}
