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

use ReflectionIntersectionType;
use ReflectionNamedType;
use ReflectionUnionType;

/*
 * Trait ParameterResolverTrait
 *
 * The ParameterResolverTrait provides utility methods for resolving parameters
 * in the dependency injection container.
 */
trait ParameterResolverTrait
{
    use ReflectionUtilsTrait;

    private function isParameterAvailable(string $paramName, array $parameters): bool
    {
        return array_key_exists($paramName, $parameters);
    }

    private function isClassType(
        ReflectionNamedType|ReflectionUnionType|ReflectionIntersectionType|null $type
    ): bool {
        return $type !== null && !$type->isBuiltin();
    }
}
