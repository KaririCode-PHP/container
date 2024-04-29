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

/*
 * Interface BindingRegistry
 *
 * The BindingRegistry interface defines the contract for registering and retrieving bindings
 * between abstractions and concrete implementations in a dependency injection container.
 */
interface BindingRegistry
{
    /*
     * Binds an abstract to a concrete implementation or a callable.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|callable|null $concrete The concrete implementation or a callable that returns the instance.
     * @param array $parametersAn array of parameters to pass to the concrete implementation's constructor.
     */
    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void;

    /*
     * Binds an abstract to a concrete implementation or a callable as a singleton.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|callable|null $concrete The concrete implementation or a callable that returns the instance.
     */
    public function singleton(string $abstract, string|callable|null $concrete = null): void;

    /*
     * Retrieves the binding definition for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     *
     * @return array|null The binding definition, or null if the abstract is not bound.
     */
    public function getBinding(string $abstract): ?array;

    /*
     * Retrieves the singleton definition for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     *
     * @return string|null The singlton definition, or null if the abstract is not bound.
     */
    public function getSingleton(string $abstract): ?string;
    /*
     * Retrieves all registered bindings.
     *
     * @return array An associative array of abstracts and their binding definitions.
     */
    public function getBindings(): array;

    /*
     * Retrieves all registered singletons.
     *
     * @return array An associative array of abstracts and their binding definitions for singletons.
     */
    public function getSingletons(): array;
}
