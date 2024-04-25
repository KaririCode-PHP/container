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

use ReflectionClass;
use ReflectionMethod;

/*
 * Class ReflectionCache
 *
 * The ReflectionCache class provides a caching mechanism for ReflectionClass and ReflectionMethod instances,
 * improving performance by avoiding redundant object creation.
 */
class ReflectionCache
{
    /*
     * @var array An array of cached ReflectionClass instances.
     */
    private static array $classCache = [];

    /*
     * @var array An array of cached ReflectionMethod instances.
     */
    private static array $methodCache = [];

    /*
     * Retrieves a cached ReflectionClass instance for the given object or class.
     *
     * @param string|object $objectOrClass The object or class for which to retrieve the ReflectionClass instance.
     *
     * @return ReflectionClass The cached ReflectionClass instance.
     */
    public static function getClassReflection(string|object $objectOrClass): ReflectionClass
    {
        $className = is_object($objectOrClass) ? get_class($objectOrClass) : $objectOrClass;

        if (!isset(self::$classCache[$className])) {
            self::$classCache[$className] = new ReflectionClass($className);
        }

        return self::$classCache[$className];
    }

    /*
     * Retrieves a cached ReflectionMethod instance for the given object and method name.
     *
     * @param object $object The object for which to retrieve the ReflectionMethod instance.
     * @param string $methodName The name of the method for which to retrieve the ReflectionMethod instance.
     * @return ReflectionMethod The cached ReflectionMethod instance.
     */
    public static function getMethodReflection(object $object, string $methodName): ReflectionMethod
    {
        $cacheKey = get_class($object) . '::' . $methodName;
        if (!isset(self::$methodCache[$cacheKey])) {
            self::$methodCache[$cacheKey] = new ReflectionMethod($object, $methodName);
        }

        return self::$methodCache[$cacheKey];
    }
}
