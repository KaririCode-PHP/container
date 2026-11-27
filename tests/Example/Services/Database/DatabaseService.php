<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Services\Database;

use KaririCode\Container\Tests\Example\Services\Contracts\DatabaseService as DatabaseServiceContract;

class DatabaseService implements DatabaseServiceContract
{
    public function query(string $sql): self
    {
        echo $sql;

        return $this;
    }

    public function insert(string $table, array $data): bool
    {
        return true;
    }

    public function update(string $table, array $data, string $condition): bool
    {
        return true;
    }

    public function delete(string $table, string $condition): bool
    {
        return true;
    }
}
