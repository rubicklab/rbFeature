<?php

declare(strict_types=1);

namespace Rubick\RbFeature\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Rubick\RbFeature\Laravel\RbFeatureServiceProvider;
use Rubick\RbFeature\Tests\Support\AutoloadProbe;

/**
 * Sanidade do autoload PSR-4 do pacote.
 *
 * Garante que o namespace base (`Rubick\RbFeature\` -> `src/`) e o namespace de
 * testes (`Rubick\RbFeature\Tests\` -> `tests/`) são resolvidos pelo Composer
 * sem `require` manual.
 */
final class AutoloadSanityTest extends TestCase
{
    public function test_resolve_namespace_base_do_pacote(): void
    {
        self::assertTrue(
            class_exists(RbFeatureServiceProvider::class),
            'O namespace base Rubick\\RbFeature\\ deve resolver para src/ via autoload PSR-4.'
        );
    }

    public function test_classe_do_pacote_pertence_ao_namespace_esperado(): void
    {
        self::assertSame(
            'Rubick\\RbFeature\\Laravel',
            (new \ReflectionClass(RbFeatureServiceProvider::class))->getNamespaceName(),
        );
    }

    public function test_resolve_namespace_de_testes_via_autoload_dev(): void
    {
        self::assertTrue(
            class_exists(AutoloadProbe::class),
            'O namespace Rubick\\RbFeature\\Tests\\ deve resolver para tests/ via autoload-dev.'
        );

        self::assertSame('rbfeature', AutoloadProbe::ping());
    }
}
