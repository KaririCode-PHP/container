<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Resolution\Decorators;

use KaririCode\Container\Exceptions\DecoratorRegistryException;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Tests\Example\Decorators\CustomDecorator;
use KaririCode\Container\Tests\Example\Decorators\InvalidDecorator;
use KaririCode\Container\Tests\Example\Services\Contracts\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;
use PHPUnit\Framework\TestCase;

final class DecoratorRegistryTest extends TestCase
{
    private DecoratorRegistry $decoratorRegistry;

    protected function setUp(): void
    {
        $this->decoratorRegistry = new DecoratorRegistry();
    }

    public function testCanRegisterAndApplyDecorator(): void
    {
        $this->decoratorRegistry->registerDecorator(LoggerService::class, CustomDecorator::class);

        $logger = new LoggerService();
        $decoratedLogger = $this->decoratorRegistry->applyDecorators(LoggerService::class, $logger);

        $this->assertInstanceOf(CustomDecorator::class, $decoratedLogger);
        $this->expectOutputString("Custom: [info] Test Log\n");
        $decoratedLogger->log("Test Log");

    }

    public function testCannotRegisterDecoratorForEmptyAbstract(): void
    {
        $this->expectException(DecoratorRegistryException::class);

        $this->decoratorRegistry->registerDecorator('', CustomDecorator::class);
    }

    public function testCannotRegisterInvalidDecorator(): void
    {
        $this->expectException(DecoratorRegistryException::class);

        $this->decoratorRegistry->registerDecorator(LoggerService::class, InvalidDecorator::class);
    }

    public function testApplyDecoratorReturnsOriginalInstanceIfNoDecoratorRegistered(): void
    {
        $logger = new LoggerService();
        $decoratedLogger = $this->decoratorRegistry->applyDecorators(LoggerService::class, $logger);

        $this->assertSame($logger, $decoratedLogger);
    }

    public function testCannotApplyInvalidDecorator(): void
    {
        $this->expectException(DecoratorRegistryException::class);

        $this->decoratorRegistry->registerDecorator(DatabaseService::class, InvalidDecorator::class);

        $databaseService = new DatabaseService();
        $this->decoratorRegistry->applyDecorators(DatabaseService::class, $databaseService);
    }

    public function testExceptionThrownWithInvalidDecoratorAndAbstract(): void
    {
        $this->expectException(DecoratorRegistryException::class);

        $this->decoratorRegistry->registerDecorator(LoggerService::class, "InvalidDecoratorReference");
    }
}
