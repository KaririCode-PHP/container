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

namespace KaririCode\Container\Contracts;

/**
 * Interface InstanceStore
 *
 * The InstanceStore interface defines the contract for storing and retrieving instances in the dependency injection container.
 */
interface InstanceStore
{
    /**
     * Stores an instance for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param object $instance The instance to be stored.
     * @throws \KaririCode\Container\Exceptions\InstanceStoreException If the abstract is empty or an instance already exists for the abstract.
     */
    public function instance(string $abstract, object $instance): void;

    /**
     * Registers an alias for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string $alias The alias to be registered for the abstract.
     * @throws \KaririCode\Container\Exceptions\InstanceStoreException If the abstract or alias is empty, or if the alias already exists.
     */
    public function alias(string $abstract, string $alias): void;

    /**
     * Retrieves the instance for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @return object|null The instance, or null if no instance exists for the abstract.
     * @throws \KaririCode\Container\Exceptions\InstanceStoreException If the abstract is empty.
     */
    public function getInstance(string $abstract): ?object;

    /**
     * Retrieves the abstract for the given alias.
     *
     * @param string $alias The alias for which to retrieve the abstract.
     * @return string|null The abstract, or null if no alias exists.
     * @throws \KaririCode\Container\Exceptions\InstanceStoreException If the alias is empty.
     */
    public function getAlias(string $alias): ?string;

    /**
     * Retrieves all stored instances.
     *
     * @return array<string, object> An associative array of abstracts and their instances.
     */
    public function getInstances(): array;

    /**
     * Retrieves all registered aliases.
     *
     * @return array<string, string> An associative array of aliases and their abstracts.
     */
    public function getAliases(): array;
}
