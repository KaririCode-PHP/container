<?php

namespace KaririCode\Container\Helpers;

use ReflectionClass;
use ReflectionMethod;

class ReflectionCache
{
    private static array $classCache = [];
    private static array $methodCache = [];

    public static function getClassReflection(string|object $objectOrClass): ReflectionClass
    {
        $className = is_object($objectOrClass) ? get_class($objectOrClass) : $objectOrClass;

        if (!isset(self::$classCache[$className])) {
            self::$classCache[$className] = new ReflectionClass($className);
        }

        return self::$classCache[$className];
    }

    public static function getMethodReflection(object $object, string $methodName): ReflectionMethod
    {
        $cacheKey = get_class($object) . '::' . $methodName;
        if (!isset(self::$methodCache[$cacheKey])) {
            self::$methodCache[$cacheKey] = new ReflectionMethod($object, $methodName);
        }

        return self::$methodCache[$cacheKey];
    }
}
