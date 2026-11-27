<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Services\Contracts;

interface DatabaseService
{
    public function query(string $sql): DatabaseService;

    public function insert(string $table, array $data): bool;

    public function update(string $table, array $data, string $condition): bool;

    public function delete(string $table, string $condition): bool;
}
