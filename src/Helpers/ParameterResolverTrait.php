<?php

declare(strict_types=1);
/*
 * This file is part of the KaririCode Framework.
 *
 * @author Walmir Silva <community@kariricode.club>
 * @link https://kariricode.org/
 *
 * @since 1.0.0
 */

namespace KaririCode\Container\Helpers;

/**
 * Trait ParameterResolverTrait
 *
 * The ParameterResolverTrait provides utility methods for resolving parameters
 * in the dependency injection container.
 *
 * @internal
 */
trait ParameterResolverTrait
{
    /**
     * @param array<string, mixed> $parameters
     */
    private function isParameterAvailable(string $paramName, array $parameters): bool
    {
        return \array_key_exists($paramName, $parameters);
    }
}
