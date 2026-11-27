<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Services\User;

use KaririCode\Container\Tests\Example\Services\Contracts\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Contracts\LoggerService;

class UserService
{
    public function __construct(
        private LoggerService $logger,
        private DatabaseService $database,
    ) {
    }

    public function createUser(string $name, string $email): bool
    {
        $this->logger->log("User created: $name ($email)");

        $userData = [
            'name' => $name,
            'email' => $email,
        ];

        return $this->database->insert('users', $userData);
    }

    public function updateUser(int $userId, array $data): bool
    {
        $this->logger->log("Atualizando usuário: $userId");

        $condition = "id = $userId";

        return $this->database->update('users', $data, $condition);
    }

    public function deleteUser(int $userId): bool
    {
        $this->logger->log("Excluindo usuário: $userId");

        $condition = "id = $userId";

        return $this->database->delete('users', $condition);
    }
}
