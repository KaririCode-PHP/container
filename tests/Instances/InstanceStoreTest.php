<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Instances;

use PHPUnit\Framework\TestCase;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Exceptions\InstanceStoreException;
use KaririCode\Container\Tests\Example\Services\Contracts\DatabaseService as DatabaseServiceContract;
use KaririCode\Container\Tests\Example\Services\Contracts\LoggerService as LoggerServiceContract;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;

final class InstanceStoreTest extends TestCase
{
    private InstanceStore $instanceStore;

    protected function setUp(): void
    {
        $this->instanceStore = new InstanceStore();
    }

    public function testCanStoreAndRetrieveInstance(): void
    {
        $databaseService = new DatabaseService();
        $this->instanceStore->instance(DatabaseServiceContract::class, $databaseService);

        $retrievedInstance = $this->instanceStore->getInstance(DatabaseServiceContract::class);
        $this->assertSame($retrievedInstance, $databaseService);
    }

    public function testCannotStoreInstanceWithEmptyAbstract(): void
    {
        $this->expectException(InstanceStoreException::class);
        $this->expectExceptionMessage("Invalid abstract: ");

        $this->instanceStore->instance('', new DatabaseService());
    }

    public function testCannotStoreInstanceTwiceForSameAbstract(): void
    {
        $loggerService = new LoggerService();
        $this->instanceStore->instance(LoggerServiceContract::class, $loggerService);

        $this->expectException(InstanceStoreException::class);

        $this->instanceStore->instance(LoggerServiceContract::class, new LoggerService());
    }

    public function testCanRegisterAndRetrieveAlias(): void
    {
        $this->instanceStore->alias(DatabaseService::class, 'DBAlias');
        $retrievedAbstract = $this->instanceStore->getAlias('DBAlias');

        $this->assertEquals(DatabaseService::class, $retrievedAbstract);
    }

    public function testCannotRegisterAliasWithEmptyAbstract(): void
    {
        $this->expectException(InstanceStoreException::class);
        $this->expectExceptionMessage("Invalid abstract: ");

        $this->instanceStore->alias('', 'EmptyAlias');
    }

    public function testCannotRegisterAliasTwiceForSameAlias(): void
    {
        $this->instanceStore->alias(DatabaseServiceContract::class, 'DBAlias');

        $this->expectException(InstanceStoreException::class);

        $this->instanceStore->alias(LoggerServiceContract::class, 'DBAlias');
    }

    public function testCannotRegisterAliasWithEmptyAlias(): void
    {
        $this->expectException(InstanceStoreException::class);

        $this->instanceStore->alias(DatabaseServiceContract::class, '');
    }

    public function testCanRetrieveInstanceWithAlias(): void
    {
        $databaseService = new DatabaseService();
        $this->instanceStore->instance(DatabaseServiceContract::class, $databaseService);

        $this->instanceStore->alias(DatabaseServiceContract::class, 'DBAlias');

        $retrievedAbstract = (string) $this->instanceStore->getAlias('DBAlias');
        $retrievedInstance = $this->instanceStore->getInstance($retrievedAbstract);

        $this->assertSame($retrievedInstance, $databaseService);
    }

    public function testCannotRetrieveInstanceWithEmptyAbstract(): void
    {
        $this->expectException(InstanceStoreException::class);
        $this->expectExceptionMessage("Invalid abstract: ");

        $this->instanceStore->getInstance('');
    }

    public function testCanRetrieveAllInstances(): void
    {
        $databaseService = new DatabaseService();
        $loggerService = new LoggerService();

        $this->instanceStore->instance(DatabaseServiceContract::class, $databaseService);
        $this->instanceStore->instance(LoggerServiceContract::class, $loggerService);

        $instances = $this->instanceStore->getInstances();

        $this->assertCount(2, $instances);
        $this->assertArrayHasKey(DatabaseServiceContract::class, $instances);
        $this->assertArrayHasKey(LoggerServiceContract::class, $instances);
    }

    public function testCanRetrieveAllAliases(): void
    {
        $this->instanceStore->alias(DatabaseServiceContract::class, 'DBAlias');
        $this->instanceStore->alias(LoggerServiceContract::class, 'LoggerAlias');

        $aliases = $this->instanceStore->getAliases();

        $this->assertCount(2, $aliases);
        $this->assertArrayHasKey('DBAlias', $aliases);
        $this->assertArrayHasKey('LoggerAlias', $aliases);
    }

    public function testGetAliasReturnsNullForNonExistentAlias(): void
    {
        $retrievedAbstract = $this->instanceStore->getAlias('NonExistentAlias');
        $this->assertNull($retrievedAbstract);
    }

    public function testGetAliasThrowsExceptionForEmptyAlias(): void
    {
        $this->expectException(InstanceStoreException::class);
        $this->expectExceptionMessage("Invalid alias: ");

        $this->instanceStore->getAlias('');
    }

}
