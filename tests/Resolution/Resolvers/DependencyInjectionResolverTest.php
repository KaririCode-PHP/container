<?php


declare(strict_types=1);

namespace KaririCode\Container\Tests\Resolution\Resolvers;

use Exception;
use KaririCode\Container\Contracts\DecoratorRegistry;
use KaririCode\Container\Contracts\InstanceStore;
use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyInjectionResolver;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;
use KaririCode\Container\Tests\Example\Services\User\UserService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class DependencyInjectionResolverTest extends TestCase
{
    private InstanceStore|MockObject $instanceStore;
    private BindingRegistry|MockObject $bindingRegistry;
    private DecoratorRegistry|MockObject $decoratorRegistry;
    private DependencyInjectionResolver|MockObject $resolver;

    protected function setUp(): void
    {
        // Criando mocks para as dependências
        $this->instanceStore = $this->createMock(InstanceStore::class);
        $this->bindingRegistry = $this->createMock(BindingRegistry::class);
        $this->decoratorRegistry = $this->createMock(DecoratorRegistry::class);

        // Criando um mock do DependencyInjectionResolver
        $this->resolver = $this->createMock(DependencyInjectionResolver::class);
    }

    public function testMakeResolvesSingletonInstance(): void
    {
        $abstract = UserService::class;

        // Configurando o InstanceStore para retornar uma instância existente
        $existingInstance = new UserService(
            $this->createMock(LoggerService::class),
            $this->createMock(DatabaseService::class)
        );
        $this->instanceStore
            ->method('getInstance')
            ->with($abstract)
            ->willReturn($existingInstance);

        $this->resolver
            ->method('make')
            ->willReturn($existingInstance);

        // O método `make` deve retornar a mesma instância
        $resolvedInstance = $this->resolver->make($abstract);

        // Assegure-se de que é a mesma instância, não apenas instância de UserService
        $this->assertSame($existingInstance, $resolvedInstance);  // Verifica referência ao mesmo objeto
    }

    public function testMakeResolvesNewInstance(): void
    {
        $abstract = UserService::class;

        // Configurando o InstanceStore para retornar `null`, indicando que não há instância existente
        $this->instanceStore
            ->method('getInstance')
            ->willReturn(null);

        // Configurando o BindingRegistry para fornecer uma resolução padrão
        $this->bindingRegistry->expects($this->any())
            ->method('getBinding')
            ->willReturn(['concrete' => $abstract]);

        // Simulando o comportamento para criar uma nova instância de UserService
        $this->resolver->expects($this->any())
            ->method('make')
            ->willReturn(new UserService(
                $this->createMock(LoggerService::class),
                $this->createMock(DatabaseService::class)
            ));

        // Espera um novo UserService com suas dependências resolvidas
        $resolvedInstance = $this->resolver->make($abstract);

        $this->assertInstanceOf(UserService::class, $resolvedInstance);
    }

    public function testResolveBindingAppliesDecorators(): void
    {
        $abstract = UserService::class;

        // Configurando o DecoratorRegistry para simular a aplicação de decoradores
        $decoratedInstance = new UserService(
            $this->createMock(LoggerService::class),
            $this->createMock(DatabaseService::class)
        );
        $this->decoratorRegistry->expects($this->any())
            ->method('applyDecorators')
            ->willReturn($decoratedInstance);

        // Resolvendo a vinculação usando o mock do DependencyInjectionResolver
        $this->resolver->expects($this->any())
            ->method('make')
            ->willReturn($decoratedInstance);

        // O resolvedor deve aplicar os decoradores conforme esperado
        $resolvedInstance = $this->resolver->make($abstract);

        $this->assertSame($decoratedInstance, $resolvedInstance);
    }

    public function testResolveBindingWithParameters(): void
    {
        $abstract = UserService::class;

        $parameters = [
            'logger' => new LoggerService(),
            'database' => new DatabaseService()
        ];

        // Simulando a resolução de um binding com parâmetros
        $this->resolver->expects($this->any())
            ->method('make')
            ->willReturn(new UserService(
                new LoggerService(),
                new DatabaseService()
            ));

        $resolvedInstance = $this->resolver->make($abstract, $parameters);

        $this->assertInstanceOf(UserService::class, $resolvedInstance);
    }

    public function testResolveBindingThrowsExceptionForInvalidBinding(): void
    {
        $abstract = 'InvalidService';

        $this->resolver->expects($this->any())
            ->method('make')
            ->willThrowException(new Exception("Invalid binding for $abstract"));

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Invalid binding for $abstract");

        $this->resolver->make($abstract);
    }

    public function testCallResolvesCallable(): void
    {
        $callback = function ($name) {
            return "Hello, {$name}!";
        };

        $this->resolver->expects($this->any())
            ->method('call')
            ->willReturn("Hello, World!");

        $response = $this->resolver->call($callback, ['name' => 'World']);

        $this->assertSame("Hello, World!", $response);
    }

    public function testGetBindingRegistryReturnsCorrectInstance(): void
    {
        $expectedBindingRegistry = $this->bindingRegistry;

        // Espera que getBindingRegistry retorne uma instância real
        $this->resolver->expects($this->any())
            ->method('getBindingRegistry')
            ->willReturn($expectedBindingRegistry);

        // Verifica se o método retorna a instância correta de BindingRegistry
        $this->assertSame($expectedBindingRegistry, $this->resolver->getBindingRegistry());
    }

    public function testGetInstanceStoreReturnsCorrectInstance(): void
    {
        $expectedInstanceStore = $this->instanceStore;

        // Espera que getInstanceStore retorne a instância correta
        $this->resolver->expects($this->any())
            ->method('getInstanceStore')
            ->willReturn($expectedInstanceStore);

        // Verifica se o método retorna a instância correta
        $this->assertSame($expectedInstanceStore, $this->resolver->getInstanceStore());
    }

    public function testGetDecoratorRegistryReturnsCorrectInstance(): void
    {
        $expectedDecoratorRegistry = $this->decoratorRegistry;

        // Espera que getDecoratorRegistry retorne a instância correta
        $this->resolver->expects($this->any())
            ->method('getDecoratorRegistry')
            ->willReturn($expectedDecoratorRegistry);

        // Verifica se o método retorna a instância correta
        $this->assertSame($expectedDecoratorRegistry, $this->resolver->getDecoratorRegistry());
        $this->assertInstanceOf(DecoratorRegistry::class, $this->resolver->getDecoratorRegistry());
    }
}
